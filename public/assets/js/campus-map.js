/**
 * TitikTemu — Gunadarma Kampus K Gedung 2 3D & Interactive 2D Indoor Map Engine
 * Features:
 * - Authentic Inverted-L Three.js Architectural Model of Gedung 2 Kampus K
 *   (Gunadarma purple mullions, mint/peach concrete bays, eyebrow shades, blue glass shaft, Lt. 3 & 6 bridges)
 * - Vertical Floor Explorer + Exploded View
 * - Inverted-L 2D SVG Floor Plan Renderer with Compass Rose, Facing Elevator Doors, Void Atrium, Stage & Skybridges
 */
(function () {
  'use strict';

  var root = document.getElementById('campus-map-app');
  if (!root) return;

  var reducedMotionMQ = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
  function prefersReducedMotion() {
    return !!(reducedMotionMQ && reducedMotionMQ.matches);
  }

  function safeParseJson(id) {
    var el = document.getElementById(id);
    if (!el) return null;
    try {
      return JSON.parse(el.textContent || '{}');
    } catch (e) {
      return null;
    }
  }

  var overview = safeParseJson('campus-map-overview-data') || { buildings: [], categoryLabels: {} };
  var initialFloor = safeParseJson('campus-map-initial-floor-data') || null;
  var apiUrl = root.getAttribute('data-api-url') || '/api/map.php';
  var browseUrl = root.getAttribute('data-browse-url') || '/browse.php';

  var state = {
    view: root.getAttribute('data-initial-view') || 'campus',
    buildingCode: 'K2',
    floorNumber: parseInt(root.getAttribute('data-initial-floor') || '3', 10) || 3,
    selectedRoomCode: root.getAttribute('data-initial-room') || '',
    exploded: false,
    floorCache: {},
    currentFloorData: initialFloor,
    panZoom: { scale: 1, tx: 0, ty: 0 }
  };

  if (initialFloor && initialFloor.building_code && initialFloor.floor_number) {
    state.floorCache[initialFloor.building_code + '-' + initialFloor.floor_number] = initialFloor;
  }

  // DOM Elements
  var modeTabs = root.querySelectorAll('[data-mode-tab]');
  var bldgBtns = root.querySelectorAll('[data-select-building]');
  var navBtns = root.querySelectorAll('[data-map-nav]');
  var crumbBuilding = document.getElementById('map-crumb-building');
  var crumbSepFloor = document.getElementById('map-crumb-sep-floor');
  var crumbFloor = document.getElementById('map-crumb-floor');
  var floorDock = document.getElementById('map-floor-dock');
  var floorDockTitle = document.getElementById('map-floor-dock-title');
  var floorListEl = document.getElementById('map-floor-list');
  var explodeBtn = document.getElementById('map-explode-btn');
  var enter2dBtn = document.getElementById('map-enter-2d-btn');

  var panel3d = document.getElementById('map-3d-panel');
  var canvas3d = document.getElementById('campus-webgl-canvas');
  var labelsLayer = document.getElementById('map-3d-labels-layer');
  var fallbackBox = document.getElementById('map-webgl-fallback');
  var hover3dTip = document.getElementById('map-3d-hover-tooltip');

  var panel2d = document.getElementById('map-2d-panel');
  var viewport2d = document.getElementById('map-2d-viewport');
  var svg2d = document.getElementById('campus-floor-svg');
  var hover2dTip = document.getElementById('map-2d-hover-tooltip');
  var floorBadge = document.getElementById('map-floor-source-badge');
  var floorNote = document.getElementById('map-floor-source-note');

  var infoDrawer = document.getElementById('map-info-drawer');
  var infoClose = document.getElementById('map-info-close');
  var infoCode = document.getElementById('map-info-code');
  var infoCatBadge = document.getElementById('map-info-cat-badge');
  var infoName = document.getElementById('map-info-name');
  var infoDesc = document.getElementById('map-info-desc');
  var infoBuilding = document.getElementById('map-info-building');
  var infoFloor = document.getElementById('map-info-floor');
  var infoCategory = document.getElementById('map-info-category');
  var infoStatus = document.getElementById('map-info-status');
  var infoProvenance = document.getElementById('map-info-provenance');
  var infoBrowseLink = document.getElementById('map-info-browse-link');

  var searchInput = document.getElementById('map-room-search');
  var searchResults = document.getElementById('map-search-results');

  function getBuilding(code) {
    var list = overview.buildings || [];
    for (var i = 0; i < list.length; i++) {
      if (list[i].code === code) return list[i];
    }
    return list[0] || null;
  }

  function escHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function svgEl(tag, attrs, textContent) {
    var el = document.createElementNS('http://www.w3.org/2000/svg', tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (k) {
        el.setAttribute(k, String(attrs[k]));
      });
    }
    if (textContent !== undefined && textContent !== null) {
      el.textContent = String(textContent);
    }
    return el;
  }

  function getFloorShortTag(flNum) {
    if (flNum === 12) return 'Audit.';
    if (flNum === 6) return 'Jemb.';
    if (flNum === 3) return 'Jemb.';
    if (flNum === 2) return 'Atrium';
    if (flNum === 1) return 'Lobi';
    return 'Kelas';
  }

  // =========================================================================
  // LEVEL SWITCHING & FLOOR DOCK
  // =========================================================================

  function setView(nextView) {
    state.view = nextView;

    modeTabs.forEach(function (btn) {
      var active = btn.getAttribute('data-mode-tab') === nextView;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    bldgBtns.forEach(function (btn) {
      btn.classList.toggle('is-active', btn.getAttribute('data-select-building') === state.buildingCode);
    });

    var bldg = getBuilding(state.buildingCode);
    if (crumbBuilding) {
      crumbBuilding.hidden = (nextView === 'campus');
      crumbBuilding.textContent = bldg ? bldg.name : 'Gedung 2 Kampus K';
    }
    if (crumbSepFloor && crumbFloor) {
      var showFloor = (nextView === 'floor');
      crumbSepFloor.hidden = !showFloor;
      crumbFloor.hidden = !showFloor;
      crumbFloor.textContent = 'Lantai ' + state.floorNumber;
    }

    if (floorDock) {
      floorDock.hidden = (nextView === 'campus');
      if (floorDockTitle) {
        floorDockTitle.textContent = 'Lantai Gedung 2 (1–12)';
      }
    }

    if (explodeBtn) {
      explodeBtn.hidden = (nextView !== 'building');
      explodeBtn.setAttribute('aria-pressed', state.exploded ? 'true' : 'false');
      explodeBtn.classList.toggle('is-active', state.exploded);
    }

    if (enter2dBtn) {
      enter2dBtn.hidden = (nextView !== 'building');
      enter2dBtn.textContent = 'Buka Denah Lantai ' + state.floorNumber + ' \u2192';
    }

    var is2D = (nextView === 'floor');
    if (panel3d) panel3d.hidden = is2D;
    if (panel2d) panel2d.hidden = !is2D;

    renderFloorDock();

    if (is2D) {
      threeEngine.setPaused(true);
      loadAndRenderFloor(state.buildingCode, state.floorNumber, state.selectedRoomCode);
    } else {
      threeEngine.setPaused(false);
      threeEngine.syncCameraToState();
    }
  }

  function renderFloorDock() {
    if (!floorListEl) return;
    var bldg = getBuilding(state.buildingCode);
    if (!bldg || !bldg.floors) return;

    floorListEl.innerHTML = '';
    var floors = bldg.floors.slice().sort(function (a, b) {
      return b.floor_number - a.floor_number;
    });

    floors.forEach(function (fl) {
      var isSelected = fl.floor_number === state.floorNumber;
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'map-floor-btn' + (isSelected ? ' is-active' : '');
      btn.setAttribute('role', 'option');
      btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      btn.setAttribute('data-floor-btn', String(fl.floor_number));

      var tag = getFloorShortTag(fl.floor_number);
      var isSpecial = (fl.floor_number === 3 || fl.floor_number === 6 || fl.floor_number === 12 || fl.floor_number === 2);
      btn.innerHTML =
        '<span class="map-floor-num">Lt. ' + fl.floor_number + '</span>' +
        '<span class="map-floor-tag ' + (isSpecial ? 'map-floor-dot--sketch' : 'map-floor-dot--neutral') + '">' + escHtml(tag) + '</span>';

      btn.addEventListener('click', function () {
        selectFloor(state.buildingCode, fl.floor_number, state.view === 'campus' ? 'building' : state.view);
      });

      floorListEl.appendChild(btn);
    });
  }

  function selectBuilding(code, targetView) {
    state.buildingCode = code || 'K2';
    state.selectedRoomCode = '';
    if (infoDrawer) infoDrawer.hidden = true;
    setView(targetView || 'building');
  }

  function selectFloor(code, floorNum, targetView, roomCodeToSelect) {
    var bldg = getBuilding(code || 'K2');
    state.buildingCode = bldg ? bldg.code : 'K2';
    var maxFl = bldg ? bldg.floors_count : 12;
    state.floorNumber = Math.max(1, Math.min(maxFl, parseInt(floorNum, 10) || 1));
    if (roomCodeToSelect !== undefined) {
      state.selectedRoomCode = roomCodeToSelect;
    } else {
      state.selectedRoomCode = '';
      if (infoDrawer) infoDrawer.hidden = true;
    }
    setView(targetView || state.view);
  }

  // =========================================================================
  // LEVEL C: INVERTED-L 2D ARCHITECTURAL SVG FLOOR PLAN RENDERER
  // =========================================================================

  function loadAndRenderFloor(buildingCode, floorNumber, roomCodeToSelect) {
    var key = buildingCode + '-' + floorNumber;
    if (state.floorCache[key]) {
      renderFloorPlan(state.floorCache[key], roomCodeToSelect);
      return;
    }

    fetch(apiUrl + '?action=floor&building=' + encodeURIComponent(buildingCode) + '&floor=' + encodeURIComponent(String(floorNumber)))
      .then(function (resp) { return resp.json(); })
      .then(function (payload) {
        if (payload && payload.ok && payload.floor) {
          state.floorCache[key] = payload.floor;
          renderFloorPlan(payload.floor, roomCodeToSelect);
        }
      })
      .catch(function () {
        if (state.currentFloorData) {
          renderFloorPlan(state.currentFloorData, roomCodeToSelect);
        }
      });
  }

  function doorPathD(door) {
    var x = door.x;
    var y = door.y;
    var r = door.r || 48;
    var d = door.dir || 'ne';
    if (d === 'ne') {
      return 'M ' + x + ' ' + y + ' L ' + (x + r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 0 ' + x + ' ' + (y - r) + ' Z';
    }
    if (d === 'nw') {
      return 'M ' + x + ' ' + y + ' L ' + (x - r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 1 ' + x + ' ' + (y - r) + ' Z';
    }
    if (d === 'se') {
      return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y + r) + ' A ' + r + ' ' + r + ' 0 0 0 ' + (x + r) + ' ' + y + ' Z';
    }
    return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y + r) + ' A ' + r + ' ' + r + ' 0 0 1 ' + (x - r) + ' ' + y + ' Z';
  }

  function renderStaircaseSymbol(stair) {
    var g = svgEl('g', { 'class': 'map-svg-stair', 'pointer-events': 'none' });
    var x = stair.x + 8;
    var y = stair.y + 8;
    var w = stair.w - 16;
    var h = stair.h - 16;
    var halfH = h / 2;
    var steps = stair.steps || 9;
    var stepX = (w - 26) / steps;

    g.appendChild(svgEl('line', {
      x1: x + 20, y1: y + halfH, x2: x + w, y2: y + halfH,
      stroke: '#334155', 'stroke-width': 3
    }));

    for (var i = 0; i <= steps; i++) {
      var tx = x + 20 + i * stepX;
      g.appendChild(svgEl('line', {
        x1: tx, y1: y + 4, x2: tx, y2: y + halfH - 5,
        stroke: '#64748b', 'stroke-width': 2
      }));
      g.appendChild(svgEl('line', {
        x1: tx, y1: y + halfH + 5, x2: tx, y2: y + h - 4,
        stroke: '#64748b', 'stroke-width': 2
      }));
    }

    var upY = y + halfH * 0.5;
    var loY = y + halfH * 1.5;
    g.appendChild(svgEl('line', {
      x1: x + 26, y1: upY, x2: x + w - 10, y2: upY,
      stroke: '#1d4ed8', 'stroke-width': 3, 'marker-end': 'url(#tt-arrow-blue)'
    }));
    g.appendChild(svgEl('line', {
      x1: x + w - 10, y1: loY, x2: x + 26, y2: loY,
      stroke: '#475569', 'stroke-width': 3, 'marker-end': 'url(#tt-arrow-slate)'
    }));
    return g;
  }

  function renderCategoryGlyph(room, geom) {
    var g = svgEl('g', { 'class': 'map-svg-glyph', 'pointer-events': 'none' });
    var cx = geom.x + geom.w / 2;
    if (room.category === 'elevator') {
      var pad = 18;
      g.appendChild(svgEl('rect', {
        x: geom.x + pad, y: geom.y + pad, width: geom.w - pad * 2, height: geom.h - pad * 2,
        fill: 'none', stroke: '#475569', 'stroke-width': 1.8, 'stroke-dasharray': '6 4', rx: 4
      }));
      g.appendChild(svgEl('line', {
        x1: geom.x + pad, y1: geom.y + pad, x2: geom.x + geom.w - pad, y2: geom.y + geom.h - pad,
        stroke: '#94a3b8', 'stroke-width': 1.4
      }));
      g.appendChild(svgEl('line', {
        x1: geom.x + geom.w - pad, y1: geom.y + pad, x2: geom.x + pad, y2: geom.y + geom.h - pad,
        stroke: '#94a3b8', 'stroke-width': 1.4
      }));
      // Draw facing sliding elevator doors on East wall (Lift 1) or West wall (Lift 2)
      var facing = room.metadata && room.metadata.facing;
      if (facing === 'east') {
        g.appendChild(svgEl('line', {
          x1: geom.x + geom.w, y1: geom.y + 46, x2: geom.x + geom.w, y2: geom.y + 134,
          stroke: '#1d4ed8', 'stroke-width': 7
        }));
      } else if (facing === 'west') {
        g.appendChild(svgEl('line', {
          x1: geom.x, y1: geom.y + 46, x2: geom.x, y2: geom.y + 134,
          stroke: '#1d4ed8', 'stroke-width': 7
        }));
      }
    } else if (room.category === 'toilet') {
      g.appendChild(svgEl('circle', {
        cx: cx, cy: geom.y + 40, r: 10, fill: 'none', stroke: '#64748b', 'stroke-width': 1.8
      }));
      g.appendChild(svgEl('rect', {
        x: cx - 10, y: geom.y + 54, width: 20, height: 14, rx: 4, fill: 'none', stroke: '#64748b', 'stroke-width': 1.8
      }));
    } else if (room.category === 'auditorium') {
      for (var r = 1; r <= 5; r++) {
        var ay = geom.y + 85 + r * 84;
        if (ay < geom.y + geom.h - 45) {
          g.appendChild(svgEl('line', {
            x1: geom.x + 65, y1: ay, x2: geom.x + geom.w - 65, y2: ay,
            stroke: '#6366f1', 'stroke-opacity': '0.38', 'stroke-width': 2.5, 'stroke-dasharray': '12 7'
          }));
        }
      }
    } else if (room.category === 'stage') {
      // Proscenium stage apron lines
      g.appendChild(svgEl('rect', {
        x: geom.x + 36, y: geom.y + 24, width: geom.w - 72, height: geom.h - 56,
        rx: 8, fill: 'none', stroke: '#a16207', 'stroke-width': 2, 'stroke-dasharray': '8 5'
      }));
      g.appendChild(svgEl('line', {
        x1: geom.x + 36, y1: geom.y + 18, x2: geom.x + geom.w - 36, y2: geom.y + 18,
        stroke: '#9a3412', 'stroke-width': 4
      }));
    }
    return g;
  }

  function renderCompassRose() {
    var cg = svgEl('g', { 'class': 'map-svg-compass', 'pointer-events': 'none' });
    // Prominent architectural compass anchored in the open outdoor courtyard corner (x=158, y=710) or top corner!
    var cx = 162;
    var cy = 675;
    cg.appendChild(svgEl('circle', {
      cx: cx, cy: cy, r: 52,
      fill: '#ffffff', stroke: '#94a3b8', 'stroke-width': 2
    }));
    cg.appendChild(svgEl('circle', {
      cx: cx, cy: cy, r: 44,
      fill: 'none', stroke: '#cbd5e1', 'stroke-width': 1.2, 'stroke-dasharray': '4 3'
    }));
    // Cardinal needles
    cg.appendChild(svgEl('polygon', {
      points: cx + ',' + (cy - 38) + ' ' + (cx + 8) + ',' + (cy - 4) + ' ' + cx + ',' + (cy - 10) + ' ' + (cx - 8) + ',' + (cy - 4),
      fill: '#1d4ed8'
    }));
    cg.appendChild(svgEl('polygon', {
      points: cx + ',' + (cy + 38) + ' ' + (cx + 7) + ',' + (cy + 4) + ' ' + cx + ',' + (cy + 10) + ' ' + (cx - 7) + ',' + (cy + 4),
      fill: '#cbd5e1'
    }));
    cg.appendChild(svgEl('line', { x1: cx - 34, y1: cy, x2: cx + 34, y2: cy, stroke: '#94a3b8', 'stroke-width': 1.5 }));
    cg.appendChild(svgEl('text', { x: cx, y: cy - 16, 'text-anchor': 'middle', 'class': 'map-svg-compass-n' }, 'U'));
    cg.appendChild(svgEl('text', { x: cx, y: cy + 28, 'text-anchor': 'middle', 'class': 'map-svg-compass-dir' }, 'S'));
    cg.appendChild(svgEl('text', { x: cx - 26, y: cy + 5, 'text-anchor': 'middle', 'class': 'map-svg-compass-dir' }, 'B'));
    cg.appendChild(svgEl('text', { x: cx + 26, y: cy + 5, 'text-anchor': 'middle', 'class': 'map-svg-compass-dir' }, 'T'));
    cg.appendChild(svgEl('text', { x: cx, y: cy + 72, 'text-anchor': 'middle', 'class': 'map-lot-caption' }, 'KOMPAS'));
    return cg;
  }

  function renderFloorPlan(floorData, roomCodeToSelect) {
    state.currentFloorData = floorData;
    if (!svg2d || !floorData) return;

    if (floorBadge) {
      floorBadge.textContent = floorData.label || ('Lantai ' + state.floorNumber);
      floorBadge.className = 'status-chip chip-published font-mono';
    }
    if (floorNote) {
      floorNote.textContent = floorData.source_note || 'Denah Lantai Gedung 2 Kampus K';
    }

    var geom = floorData.geometry || {};
    var fp = geom.footprint || { x: 60, y: 60, w: 880, h: 1120 };
    var polyPts = geom.footprintPolygon || '';

    svg2d.innerHTML = '';
    svg2d.setAttribute('viewBox', '0 0 ' + (floorData.viewbox_w || 1000) + ' ' + (floorData.viewbox_h || 1240));

    var defs = svgEl('defs');
    var gridPat = svgEl('pattern', { id: 'tt-cad-grid', width: 40, height: 40, patternUnits: 'userSpaceOnUse' });
    gridPat.appendChild(svgEl('path', { d: 'M 40 0 L 0 0 0 40', fill: 'none', stroke: '#e2e8f0', 'stroke-width': 1 }));
    defs.appendChild(gridPat);

    var outdoorPat = svgEl('pattern', { id: 'tt-outdoor-dots', width: 18, height: 18, patternUnits: 'userSpaceOnUse' });
    outdoorPat.appendChild(svgEl('circle', { cx: 9, cy: 9, r: 1.5, fill: '#94a3b8', 'fill-opacity': '0.45' }));
    defs.appendChild(outdoorPat);

    var arrowBlue = svgEl('marker', { id: 'tt-arrow-blue', markerWidth: 8, markerHeight: 8, refX: 6, refY: 3, orient: 'auto' });
    arrowBlue.appendChild(svgEl('path', { d: 'M0,0 L0,6 L7,3 z', fill: '#1d4ed8' }));
    defs.appendChild(arrowBlue);

    var arrowSlate = svgEl('marker', { id: 'tt-arrow-slate', markerWidth: 8, markerHeight: 8, refX: 6, refY: 3, orient: 'auto' });
    arrowSlate.appendChild(svgEl('path', { d: 'M0,0 L0,6 L7,3 z', fill: '#475569' }));
    defs.appendChild(arrowSlate);

    svg2d.appendChild(defs);

    var panZoomLayer = svgEl('g', { id: 'map-svg-panzoom' });
    svg2d.appendChild(panZoomLayer);

    // 1. Site drafting background + Inverted-L Building Slab
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1240, fill: '#f8fafc', rx: 16 }));
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1240, fill: 'url(#tt-cad-grid)', rx: 16 }));

    // Outdoor Tanah Kosong (Southwest notch OUTSIDE Inverted-L building)
    if (geom.outdoorLot) {
      var lot = geom.outdoorLot;
      panZoomLayer.appendChild(svgEl('rect', {
        x: lot.x, y: lot.y, width: lot.w, height: lot.h,
        fill: '#eef3ee', stroke: '#cbd5e1', 'stroke-width': 1.5, 'stroke-dasharray': '6 6'
      }));
      panZoomLayer.appendChild(svgEl('rect', {
        x: lot.x, y: lot.y, width: lot.w, height: lot.h,
        fill: 'url(#tt-outdoor-dots)'
      }));
      panZoomLayer.appendChild(svgEl('text', {
        x: lot.x + lot.w / 2, y: lot.y + lot.h * 0.56,
        'text-anchor': 'middle', 'class': 'map-lot-caption'
      }, 'TANAH KOSONG'));
      panZoomLayer.appendChild(svgEl('text', {
        x: lot.x + lot.w / 2, y: lot.y + lot.h * 0.56 + 18,
        'text-anchor': 'middle', 'class': 'map-lot-sub'
      }, '(Area Luar Gedung)'));
    }

    // Building shadow & white architectural slab in Inverted-L shape
    if (polyPts) {
      panZoomLayer.appendChild(svgEl('polygon', {
        points: polyPts,
        transform: 'translate(8 10)',
        fill: 'rgba(11, 19, 36, 0.08)'
      }));
      panZoomLayer.appendChild(svgEl('polygon', {
        points: polyPts,
        fill: '#ffffff'
      }));
    } else {
      panZoomLayer.appendChild(svgEl('rect', { x: fp.x, y: fp.y, width: fp.w, height: fp.h, fill: '#ffffff' }));
    }

    // Skybridge indicator on Lantai 3 & Lantai 6
    if (geom.skybridge) {
      var sb = geom.skybridge;
      panZoomLayer.appendChild(svgEl('rect', {
        x: sb.x, y: sb.y, width: sb.w, height: sb.h,
        fill: '#e0f2fe', stroke: '#0284c7', 'stroke-width': 2.5
      }));
      panZoomLayer.appendChild(svgEl('line', {
        x1: sb.x + 8, y1: sb.y + sb.h / 2, x2: sb.x + sb.w - 4, y2: sb.y + sb.h / 2,
        stroke: '#0369a1', 'stroke-width': 2, 'stroke-dasharray': '5 4'
      }));
      panZoomLayer.appendChild(svgEl('text', {
        x: Math.max(12, sb.x), y: sb.y - 10,
        'text-anchor': 'start', 'class': 'map-bridge-label'
      }, sb.label || 'JEMBATAN'));
    }

    // 2. Corridors underlay
    (geom.corridors || []).forEach(function (c) {
      panZoomLayer.appendChild(svgEl('rect', {
        x: c.x, y: c.y, width: c.w, height: c.h,
        fill: '#f1f5f9'
      }));
    });

    // 3. Independent Clickable SVG Rooms
    var roomsGroup = svgEl('g', { id: 'map-svg-rooms-layer' });
    (floorData.rooms || []).forEach(function (rm) {
      var rg = rm.geometry || {};
      var isVoid = !!(rm.metadata && rm.metadata.is_void);
      var isSelected = state.selectedRoomCode && state.selectedRoomCode.toLowerCase() === rm.room_code.toLowerCase();
      var roomClass = 'map-svg-room map-svg-room--' + rm.category +
        (isVoid ? ' map-svg-room--void' : '') +
        (isSelected ? ' is-selected' : '');

      var g = svgEl('g', {
        'class': roomClass,
        'data-room-code': rm.room_code,
        'tabindex': '0',
        'role': 'button',
        'aria-label': rm.room_name + ' (' + rm.room_code + ')'
      });

      g.appendChild(svgEl('rect', {
        'class': 'map-room-fill',
        x: rg.x, y: rg.y, width: rg.w, height: rg.h
      }));

      // Void Atrium architectural crossed open-to-below diagonals (Lantai 2)
      if (isVoid) {
        g.appendChild(svgEl('rect', {
          x: rg.x + 10, y: rg.y + 10, width: rg.w - 20, height: rg.h - 20,
          fill: 'none', stroke: '#94a3b8', 'stroke-width': 2, 'pointer-events': 'none'
        }));
        g.appendChild(svgEl('line', {
          x1: rg.x + 12, y1: rg.y + 12, x2: rg.x + rg.w - 12, y2: rg.y + rg.h - 12,
          stroke: '#94a3b8', 'stroke-width': 1.8, 'stroke-dasharray': '10 8', 'pointer-events': 'none'
        }));
        g.appendChild(svgEl('line', {
          x1: rg.x + rg.w - 12, y1: rg.y + 12, x2: rg.x + 12, y2: rg.y + rg.h - 12,
          stroke: '#94a3b8', 'stroke-width': 1.8, 'stroke-dasharray': '10 8', 'pointer-events': 'none'
        }));
      }

      g.appendChild(renderCategoryGlyph(rm, rg));

      var cx = rg.x + rg.w / 2;
      var cy = rg.y + rg.h / 2;
      var labelWrapY = (rm.category === 'toilet' && rg.h >= 150) ? (cy + 20) : cy;
      if (rm.category !== 'staircase') {
        var showSub = (rg.w >= 120 && rg.h >= 100);
        g.appendChild(svgEl('text', {
          'class': 'map-room-code-label',
          x: cx,
          y: showSub ? labelWrapY - 8 : labelWrapY + 5,
          'text-anchor': 'middle',
          'pointer-events': 'none'
        }, rm.room_code));

        if (showSub) {
          var shortName = rm.room_name.replace(/\s*\([^)]*\)/g, '');
          if (shortName.length > 22) shortName = shortName.slice(0, 20) + '...';
          g.appendChild(svgEl('text', {
            'class': 'map-room-name-label',
            x: cx,
            y: labelWrapY + 14,
            'text-anchor': 'middle',
            'pointer-events': 'none'
          }, shortName));
        }
      }

      g.addEventListener('mouseenter', function () {
        if (hover2dTip) {
          hover2dTip.textContent = rm.room_code + ' — ' + rm.room_name;
          hover2dTip.hidden = false;
        }
      });
      g.addEventListener('mousemove', function (ev) {
        if (hover2dTip && panel2d) {
          var rect = panel2d.getBoundingClientRect();
          hover2dTip.style.transform = 'translate3d(' + Math.round(ev.clientX - rect.left + 14) + 'px,' + Math.round(ev.clientY - rect.top - 36) + 'px,0)';
        }
      });
      g.addEventListener('mouseleave', function () {
        if (hover2dTip) hover2dTip.hidden = true;
      });
      g.addEventListener('click', function (ev) {
        ev.stopPropagation();
        if (hover2dTip) hover2dTip.hidden = true;
        selectRoom(rm);
      });
      g.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' || ev.key === ' ') {
          ev.preventDefault();
          selectRoom(rm);
        }
      });

      roomsGroup.appendChild(g);
    });
    panZoomLayer.appendChild(roomsGroup);

    // 4. Staircases
    var stairsGroup = svgEl('g', { id: 'map-svg-stairs-layer', 'pointer-events': 'none' });
    (geom.stairs || []).forEach(function (st) {
      stairsGroup.appendChild(renderStaircaseSymbol(st));
      stairsGroup.appendChild(svgEl('text', {
        'class': 'map-stair-caption',
        x: st.x + st.w / 2,
        y: st.y + st.h + 20,
        'text-anchor': 'middle'
      }, st.label || 'Tangga'));
    });
    panZoomLayer.appendChild(stairsGroup);

    // 5. Door swing arcs ('D')
    var doorsGroup = svgEl('g', { id: 'map-svg-doors-layer', 'pointer-events': 'none' });
    (geom.doors || []).forEach(function (dr) {
      doorsGroup.appendChild(svgEl('path', {
        'class': 'map-svg-door-arc',
        d: doorPathD(dr),
        fill: 'rgba(29, 78, 216, 0.06)',
        stroke: '#3b82f6',
        'stroke-width': 2,
        'stroke-dasharray': '4 3'
      }));
    });
    panZoomLayer.appendChild(doorsGroup);

    // 6. Structural Inverted-L Walls & Partitions
    var wallsGroup = svgEl('g', { id: 'map-svg-walls-layer', 'pointer-events': 'none' });
    (geom.walls || []).forEach(function (w) {
      wallsGroup.appendChild(svgEl('line', {
        x1: w.x1, y1: w.y1, x2: w.x2, y2: w.y2,
        stroke: w.kind === 'structural' ? '#0f172a' : '#1e293b',
        'stroke-width': w.kind === 'structural' ? 14 : 8,
        'stroke-linecap': 'square'
      }));
    });
    (geom.entrances || []).forEach(function (ent) {
      wallsGroup.appendChild(svgEl('line', {
        x1: ent.x1, y1: ent.y1, x2: ent.x2, y2: ent.y2,
        stroke: '#facc15', 'stroke-width': 14
      }));
      wallsGroup.appendChild(svgEl('text', {
        x: (ent.x1 + ent.x2) / 2, y: ent.y1 + 28,
        'text-anchor': 'middle', 'class': 'map-entrance-label'
      }, ent.label || 'PINTU MASUK'));
    });
    panZoomLayer.appendChild(wallsGroup);

    // 7. Full Architectural Compass Rose (U / S / B / T)
    panZoomLayer.appendChild(renderCompassRose());

    resetPanZoom();

    if (roomCodeToSelect) {
      var target = (floorData.rooms || []).find(function (r) {
        return r.room_code.toLowerCase() === String(roomCodeToSelect).toLowerCase();
      });
      if (target) selectRoom(target);
    }
  }

  // =========================================================================
  // LEVEL D: ROOM SELECTION & INFO DRAWER
  // =========================================================================

  function selectRoom(room) {
    state.selectedRoomCode = room.room_code;
    if (svg2d) {
      svg2d.querySelectorAll('.map-svg-room').forEach(function (el) {
        el.classList.toggle('is-selected', el.getAttribute('data-room-code') === room.room_code);
      });
    }

    var fl = state.currentFloorData;
    var bldg = getBuilding(state.buildingCode);

    if (infoCode) infoCode.textContent = room.room_code;
    if (infoCatBadge) infoCatBadge.textContent = room.category_label || room.category;
    if (infoName) infoName.textContent = room.room_name;
    if (infoDesc) infoDesc.textContent = room.description || 'Ruangan pada Gedung 2 Kampus K.';
    if (infoBuilding) infoBuilding.textContent = bldg ? bldg.name : 'Gedung 2 Kampus K';
    if (infoFloor) infoFloor.textContent = fl ? fl.label : ('Lantai ' + state.floorNumber);
    if (infoCategory) infoCategory.textContent = room.category_label || room.category;
    if (infoStatus) infoStatus.textContent = 'Tersedia';
    if (infoProvenance) infoProvenance.textContent = fl ? fl.source_note : '';
    if (infoBrowseLink) infoBrowseLink.href = browseUrl + '?q=' + encodeURIComponent('Gedung 2');

    if (infoDrawer) infoDrawer.hidden = false;
  }

  function clearRoomSelection() {
    state.selectedRoomCode = '';
    if (svg2d) {
      svg2d.querySelectorAll('.map-svg-room.is-selected').forEach(function (el) {
        el.classList.remove('is-selected');
      });
    }
    if (infoDrawer) infoDrawer.hidden = true;
  }

  function applyPanZoom() {
    var g = document.getElementById('map-svg-panzoom');
    if (!g) return;
    g.setAttribute('transform', 'translate(' + state.panZoom.tx + ' ' + state.panZoom.ty + ') scale(' + state.panZoom.scale + ')');
  }

  function resetPanZoom() {
    state.panZoom = { scale: 1, tx: 0, ty: 0 };
    applyPanZoom();
  }

  function adjust2dZoom(factor) {
    var oldScale = state.panZoom.scale;
    var nextScale = Math.max(0.7, Math.min(3.5, oldScale * factor));
    if (nextScale === oldScale) return;
    var cx = 500;
    var cy = 620;
    state.panZoom.tx = cx - (cx - state.panZoom.tx) * (nextScale / oldScale);
    state.panZoom.ty = cy - (cy - state.panZoom.ty) * (nextScale / oldScale);
    state.panZoom.scale = nextScale;
    applyPanZoom();
  }

  if (viewport2d) {
    var dragging = false;
    var moved = false;
    var startX = 0;
    var startY = 0;
    var baseTx = 0;
    var baseTy = 0;

    viewport2d.addEventListener('pointerdown', function (ev) {
      if (ev.button !== 0) return;
      dragging = true;
      moved = false;
      startX = ev.clientX;
      startY = ev.clientY;
      baseTx = state.panZoom.tx;
      baseTy = state.panZoom.ty;
    });

    window.addEventListener('pointermove', function (ev) {
      if (!dragging || !svg2d) return;
      var dx = ev.clientX - startX;
      var dy = ev.clientY - startY;
      if (Math.abs(dx) > 4 || Math.abs(dy) > 4) moved = true;
      var rect = svg2d.getBoundingClientRect();
      var ratioX = rect.width ? (1000 / rect.width) : 1;
      var ratioY = rect.height ? (1240 / rect.height) : 1;
      state.panZoom.tx = Math.max(-650, Math.min(650, baseTx + dx * ratioX));
      state.panZoom.ty = Math.max(-650, Math.min(650, baseTy + dy * ratioY));
      applyPanZoom();
    });

    window.addEventListener('pointerup', function () {
      dragging = false;
    });

    viewport2d.addEventListener('click', function (ev) {
      if (moved) return;
      if (!ev.target.closest('.map-svg-room')) {
        clearRoomSelection();
      }
    });

    viewport2d.addEventListener('wheel', function (ev) {
      ev.preventDefault();
      adjust2dZoom(ev.deltaY < 0 ? 1.14 : 0.88);
    }, { passive: false });
  }

  // =========================================================================
  // SEARCH & JUMP-TO-FLOOR NAVIGATION
  // =========================================================================

  var searchTimer = null;
  function runSearch(q) {
    var trimmed = (q || '').trim();
    if (!searchResults) return;
    if (trimmed.length < 1) {
      searchResults.hidden = true;
      searchResults.innerHTML = '';
      return;
    }

    fetch(apiUrl + '?action=search&q=' + encodeURIComponent(trimmed))
      .then(function (r) { return r.json(); })
      .then(function (payload) {
        if (!payload || !payload.ok) return;
        var items = payload.results || [];
        searchResults.innerHTML = '';
        if (items.length === 0) {
          searchResults.innerHTML = '<div class="map-search-empty">Tidak ditemukan ruangan cocok dengan "' + escHtml(trimmed) + '"</div>';
          searchResults.hidden = false;
          return;
        }

        items.forEach(function (item) {
          var row = document.createElement('button');
          row.type = 'button';
          row.className = 'map-search-item';
          row.setAttribute('role', 'option');
          row.innerHTML =
            '<div class="map-search-item-main">' +
              '<span class="map-room-code-badge font-mono">' + escHtml(item.room_code) + '</span>' +
              '<strong>' + escHtml(item.room_name) + '</strong>' +
            '</div>' +
            '<div class="map-search-item-meta">' +
              escHtml(item.building_name) + ' &bull; ' + escHtml(item.floor_label) +
            '</div>';
          row.addEventListener('click', function () {
            searchResults.hidden = true;
            selectFloor(item.building_code, item.floor_number, 'floor', item.room_code);
          });
          searchResults.appendChild(row);
        });
        searchResults.hidden = false;
      })
      .catch(function () {});
  }

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(function () {
        runSearch(searchInput.value);
      }, 180);
    });
    searchInput.addEventListener('focus', function () {
      if (searchInput.value.trim().length > 0 && searchResults && searchResults.children.length > 0) {
        searchResults.hidden = false;
      }
    });
    document.addEventListener('click', function (ev) {
      if (searchResults && !ev.target.closest('.map-search-wrap')) {
        searchResults.hidden = true;
      }
    });
  }

  // =========================================================================
  // REALISTIC THREE.JS ARCHITECTURAL GEDUNG 2 KAMPUS K SCENE
  // =========================================================================

  var threeEngine = (function () {
    var renderer = null;
    var scene = null;
    var camera = null;
    var controls = null;
    var raycaster = null;
    var pointer = null;
    var rafId = null;
    var paused = false;
    var fallbackMode = false;
    var pickMeshes = [];
    var floorGroups = [];
    var bldgRootGroup = null;
    var hoverFloorGroup = null;
    var targetCamPos = null;
    var targetLookAt = null;
    var labelEl = null;
    var pointerDownXY = { x: 0, y: 0 };

    function enableFallback() {
      fallbackMode = true;
      if (canvas3d) canvas3d.hidden = true;
      if (labelsLayer) labelsLayer.hidden = true;
      if (fallbackBox) fallbackBox.hidden = false;
      if (!fallbackBox) return;
      fallbackBox.querySelectorAll('[data-iso-building]').forEach(function (el) {
        el.addEventListener('click', function () {
          selectBuilding(el.getAttribute('data-iso-building'), 'building');
        });
      });
    }

    function createPineTree(x, z, scale) {
      var THREE = window.THREE;
      var g = new THREE.Group();
      var trunk = new THREE.Mesh(
        new THREE.CylinderGeometry(0.24 * scale, 0.36 * scale, 2.5 * scale, 7),
        new THREE.MeshStandardMaterial({ color: 0x5d4037, roughness: 0.9 })
      );
      trunk.position.y = 1.25 * scale;
      var c1 = new THREE.Mesh(
        new THREE.ConeGeometry(1.9 * scale, 3.6 * scale, 7),
        new THREE.MeshStandardMaterial({ color: 0x2e6f40, roughness: 0.85 })
      );
      c1.position.y = 3.8 * scale;
      var c2 = new THREE.Mesh(
        new THREE.ConeGeometry(1.4 * scale, 3.0 * scale, 7),
        new THREE.MeshStandardMaterial({ color: 0x388e52, roughness: 0.85 })
      );
      c2.position.y = 5.4 * scale;
      g.add(trunk, c1, c2);
      g.position.set(x, 0, z);
      return g;
    }

    // Build Inverted-L Extrude Shape centered cleanly around (0, 0) on XZ
    // Coordinates in meters: Total width ~22m (X: -11..+11), Total depth ~28m (Z: -14..+14)
    // Notch Tanah Kosong at Southwest (X: -11..-4.8, Z: +0.5..+14)
    function createInvertedLShape(inset) {
      var THREE = window.THREE;
      var pad = inset || 0;
      var minX = -11 + pad;
      var maxX = 11 - pad;
      var notchX = -4.6 + pad;
      var minZ = -14 + pad;  // Utara (Lift & Toilet)
      var midZ = 0.0 - pad;  // Batas bawah Tangga Utama
      var maxZ = 14 - pad;   // Selatan

      var s = new THREE.Shape();
      // Shape in 2D (x, y) will be rotated -PI/2 around X so y becomes -z (or rotated +PI/2 around X so y becomes z)
      // Let's map Shape.x -> World.x, Shape.y -> World.-z (so rotating rx = -PI/2 maps (x, y) -> (x, 0, -y)):
      // Therefore to get World Z, pass (-z) as Shape Y!
      s.moveTo(minX, -minZ);
      s.lineTo(maxX, -minZ);
      s.lineTo(maxX, -maxZ);
      s.lineTo(notchX, -maxZ);
      s.lineTo(notchX, -midZ);
      s.lineTo(minX, -midZ);
      s.closePath();
      return s;
    }

    function buildGunadarmaGedung2(bInfo) {
      var THREE = window.THREE;
      bldgRootGroup = new THREE.Group();
      scene.add(bldgRootGroup);

      // Materials matched to real photo (media_1795787515012_5edd733b.jpg)
      var matPurple = new THREE.MeshStandardMaterial({ color: 0x5c3270, roughness: 0.58, metalness: 0.12 });
      var matLimeWall = new THREE.MeshStandardMaterial({ color: 0xcbe5a8, roughness: 0.78, metalness: 0.05 });
      var matPeachWall = new THREE.MeshStandardMaterial({ color: 0xe6aa79, roughness: 0.76, metalness: 0.05 });
      var matLedge = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.6 });
      var matGlassDark = new THREE.MeshStandardMaterial({ color: 0x162944, roughness: 0.16, metalness: 0.45 });
      var matGlassBlue = new THREE.MeshStandardMaterial({
        color: 0x3b82c4, roughness: 0.14, metalness: 0.35, transparent: true, opacity: 0.88
      });
      var matPodium = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.72 });
      var matHighlight = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.42, metalness: 0.15 });
      var matHover = new THREE.MeshStandardMaterial({ color: 0x93c5fd, roughness: 0.45 });

      var floorH = 2.45;
      var slabShape = createInvertedLShape(0);
      var extGeo = new THREE.ExtrudeGeometry(slabShape, {
        depth: floorH - 0.12,
        bevelEnabled: false,
        steps: 1
      });
      extGeo.rotateX(-Math.PI / 2);

      var floors = bInfo.floors || [];

      // Courtyard site base (including green Tanah Kosong Southwest pocket inside outer lot rect)
      var tanahKosong = new THREE.Mesh(
        new THREE.BoxGeometry(6.4, 0.16, 14.0),
        new THREE.MeshStandardMaterial({ color: 0x86efac, roughness: 0.92 })
      );
      tanahKosong.position.set(-7.8, 0.08, 7.0);
      tanahKosong.receiveShadow = true;
      bldgRootGroup.add(tanahKosong);

      // Stone plinth beneath Inverted-L footprint
      var plinthGeo = new THREE.ExtrudeGeometry(createInvertedLShape(-0.6), { depth: 0.45, bevelEnabled: false });
      plinthGeo.rotateX(-Math.PI / 2);
      var plinth = new THREE.Mesh(plinthGeo, matPodium);
      plinth.receiveShadow = true;
      bldgRootGroup.add(plinth);

      // Ground Floor Canopy & Lobi Entrance (South/East facade)
      var canopy = new THREE.Mesh(
        new THREE.BoxGeometry(7.5, 0.32, 3.2),
        matPurple
      );
      canopy.position.set(3.2, 2.75, 15.6);
      canopy.castShadow = true;
      bldgRootGroup.add(canopy);
      var canopyTrim = new THREE.Mesh(
        new THREE.BoxGeometry(7.7, 0.12, 3.35),
        new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.4 })
      );
      canopyTrim.position.set(3.2, 2.95, 15.6);
      bldgRootGroup.add(canopyTrim);

      // Continuous vertical Gunadarma Purple structural columns around Inverted-L perimeter bays
      var pillarCoords = [
        [11.05, -14.05], [11.05, -7.0], [11.05, 0.0], [11.05, 7.0], [11.05, 14.05],
        [-4.65, 14.05], [3.2, 14.05],
        [-4.65, 7.0], [-4.65, 0.0],
        [-11.05, 0.0], [-11.05, -7.0], [-11.05, -14.05],
        [-3.5, -14.05], [3.8, -14.05]
      ];
      var totalH = floors.length * (floorH + 0.08) + 0.5;
      pillarCoords.forEach(function (pt) {
        var col = new THREE.Mesh(new THREE.BoxGeometry(0.78, totalH, 0.78), matPurple);
        col.position.set(pt[0], totalH / 2 + 0.35, pt[1]);
        col.castShadow = true;
        col.userData.isSpineCol = true;
        bldgRootGroup.add(col);
      });

      // Signature Blue Glass Vertical Curtain Tower at North-West Corner Core (Lift + Tangga bay)
      var glassShaft = new THREE.Mesh(
        new THREE.BoxGeometry(4.4, totalH - 0.8, 7.2),
        matGlassBlue
      );
      glassShaft.position.set(-8.85, totalH / 2 + 0.25, -10.45);
      glassShaft.userData.isSpineCol = true;
      bldgRootGroup.add(glassShaft);

      // Edge geometry for subtle crisp architectural floor slabs
      var edgeGeo = new THREE.EdgesGeometry(extGeo);

      floors.forEach(function (fl, idx) {
        var fg = new THREE.Group();
        var baseY = 0.45 + idx * (floorH + 0.08);
        fg.position.y = baseY;

        // Main concrete volume matched to Gunadarma Kampus K colors
        var bodyMat = matLimeWall.clone();
        if (fl.floor_number <= 2) {
          bodyMat = matGlassDark.clone(); // 2-level dark reflective podium glass
        } else if (fl.floor_number >= 10) {
          bodyMat = matPeachWall.clone(); // upper peach/apricot levels seen in real photo
        }

        var shell = new THREE.Mesh(extGeo, bodyMat);
        shell.castShadow = true;
        shell.receiveShadow = true;
        shell.add(new THREE.LineSegments(edgeGeo, new THREE.LineBasicMaterial({ color: 0x3b204a, transparent: true, opacity: 0.32 })));
        fg.add(shell);

        // Recessed Casement Windows & Projecting White Sun-Shading Eyebrow Ledges on floors 3..11
        if (fl.floor_number >= 3 && fl.floor_number <= 11) {
          // East long facade windows + projecting white sun-shades (brise-soleil)
          [-10.5, -3.5, 3.5, 10.5].forEach(function (wz) {
            var winPane = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.35, 3.8), matGlassDark);
            winPane.position.set(11.02, floorH * 0.46, wz);
            fg.add(winPane);

            var shade = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.14, 4.3), matLedge);
            shade.position.set(11.3, floorH * 0.82, wz);
            fg.add(shade);
          });

          // South stem facade windows + shades
          [-0.8, 6.8].forEach(function (wx) {
            var winS = new THREE.Mesh(new THREE.BoxGeometry(4.0, 1.35, 0.14), matGlassDark);
            winS.position.set(wx, floorH * 0.46, 14.02);
            fg.add(winS);

            var shadeS = new THREE.Mesh(new THREE.BoxGeometry(4.5, 0.14, 0.68), matLedge);
            shadeS.position.set(wx, floorH * 0.82, 14.3);
            fg.add(shadeS);
          });

          // Inner L-notch West wall facing Tanah Kosong
          [3.6, 10.2].forEach(function (wzInner) {
            var winW = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.35, 3.6), matGlassDark);
            winW.position.set(-4.62, floorH * 0.46, wzInner);
            fg.add(winW);

            var shadeW = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.14, 4.0), matLedge);
            shadeW.position.set(-4.92, floorH * 0.82, wzInner);
            fg.add(shadeW);
          });
        }

        // Jembatan Penghubung (Skybridge wing projecting West) on Lantai 3 & Lantai 6!
        if (fl.floor_number === 3 || fl.floor_number === 6) {
          var bridgeGroup = new THREE.Group();
          var bridgeDeck = new THREE.Mesh(new THREE.BoxGeometry(7.2, 0.35, 3.6), matLimeWall);
          bridgeDeck.position.set(-14.6, 0.2, -5.2);
          var bridgeGlass = new THREE.Mesh(new THREE.BoxGeometry(7.1, 1.45, 3.2), matGlassDark);
          bridgeGlass.position.set(-14.6, 1.1, -5.2);
          var bridgeRoof = new THREE.Mesh(new THREE.BoxGeometry(7.4, 0.32, 3.8), matPurple);
          bridgeRoof.position.set(-14.6, 1.98, -5.2);
          bridgeGroup.add(bridgeDeck, bridgeGlass, bridgeRoof);
          bridgeGroup.castShadow = true;
          fg.add(bridgeGroup);
        }

        // Auditorium Top Crown Accent on Floor 12
        if (fl.floor_number === 12) {
          var roofTop = new THREE.Mesh(new THREE.BoxGeometry(11.5, 1.2, 15.0), matPurple);
          roofTop.position.set(3.2, floorH + 0.55, 1.0);
          roofTop.castShadow = true;
          fg.add(roofTop);
        }

        fg.userData = {
          buildingCode: 'K2',
          buildingName: bInfo.name,
          floorNumber: fl.floor_number,
          baseY: baseY,
          idx: idx,
          shellMesh: shell,
          originalColor: bodyMat.color.getHex(),
          matHighlight: matHighlight,
          matHover: matHover
        };
        shell.userData.floorGroup = fg;

        bldgRootGroup.add(fg);
        floorGroups.push(fg);
        pickMeshes.push(shell);
      });

      // Floating Pill Label for Campus View
      if (labelsLayer) {
        labelEl = document.createElement('button');
        labelEl.type = 'button';
        labelEl.className = 'map-3d-tag';
        labelEl.innerHTML = '<strong>Gedung 2 Kampus K</strong><span>12 Lantai</span>';
        labelEl.addEventListener('click', function () {
          selectBuilding('K2', 'building');
        });
        labelsLayer.appendChild(labelEl);
      }
    }

    function updateLabelPosition() {
      if (!camera || !canvas3d || !labelEl || !labelsLayer) return;
      var w = canvas3d.clientWidth;
      var h = canvas3d.clientHeight;
      if (!w || !h) return;
      labelsLayer.hidden = (state.view !== 'campus');
      if (state.view !== 'campus') return;

      var pos = new window.THREE.Vector3(0, 12 * 2.55 + 4.5, 0);
      pos.project(camera);
      if (pos.z > 1) {
        labelEl.hidden = true;
        return;
      }
      labelEl.hidden = false;
      var px = Math.max(96, Math.min(w - 96, (pos.x * 0.5 + 0.5) * w));
      var py = Math.max(46, Math.min(h - 28, (-pos.y * 0.5 + 0.5) * h));
      labelEl.style.transform = 'translate3d(' + Math.round(px) + 'px,' + Math.round(py) + 'px,0) translate(-50%, -100%)';
    }

    function refreshSlabHighlights() {
      floorGroups.forEach(function (fg) {
        var ud = fg.userData;
        var shell = ud.shellMesh;
        var isSelected = (state.view === 'building' && ud.floorNumber === state.floorNumber);
        var isHovered = (hoverFloorGroup === fg);

        if (isSelected) {
          shell.material.color.setHex(0xfacc15);
          shell.material.emissive && shell.material.emissive.setHex(0x3a2a00);
        } else if (isHovered) {
          shell.material.color.setHex(0x93c5fd);
          shell.material.emissive && shell.material.emissive.setHex(0x0b224d);
        } else {
          shell.material.color.setHex(ud.originalColor);
          shell.material.emissive && shell.material.emissive.setHex(0x000000);
        }
      });
    }

    function syncCameraToState(instant) {
      if (fallbackMode || !camera || !controls || !window.THREE) return;
      var THREE = window.THREE;
      var portraitScale = (camera.aspect && camera.aspect < 1.05) ? Math.min(1.85, 1.3 / Math.max(0.55, camera.aspect)) : 1.0;

      if (state.view === 'campus') {
        targetCamPos = new THREE.Vector3(-29 * portraitScale, 32 * portraitScale, 50 * portraitScale);
        targetLookAt = new THREE.Vector3(-1, 14.5, 0);
      } else {
        var midH = state.exploded ? 23 : 14.5;
        targetCamPos = new THREE.Vector3(-25 * portraitScale, midH + 12 * portraitScale, 42 * portraitScale);
        targetLookAt = new THREE.Vector3(0, midH, 0);
      }
      if (instant || prefersReducedMotion()) {
        camera.position.copy(targetCamPos);
        controls.target.copy(targetLookAt);
        targetCamPos = null;
        targetLookAt = null;
      }
      refreshSlabHighlights();
    }

    function handleResize() {
      if (fallbackMode || !renderer || !camera || !canvas3d) return;
      var rect = canvas3d.parentElement.getBoundingClientRect();
      var w = Math.max(240, Math.floor(rect.width));
      var h = Math.max(320, Math.floor(rect.height));
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h, false);
    }

    function animate() {
      if (paused || fallbackMode) return;
      rafId = window.requestAnimationFrame(animate);

      if (targetCamPos && targetLookAt) {
        camera.position.lerp(targetCamPos, 0.09);
        controls.target.lerp(targetLookAt, 0.09);
        if (camera.position.distanceTo(targetCamPos) < 0.15) {
          targetCamPos = null;
          targetLookAt = null;
        }
      }

      var gapAdd = (state.view === 'building' && state.exploded) ? 1.85 : 0;
      floorGroups.forEach(function (fg) {
        var ud = fg.userData;
        var goalY = ud.baseY + ud.idx * gapAdd;
        if (prefersReducedMotion()) {
          fg.position.y = goalY;
        } else {
          fg.position.y += (goalY - fg.position.y) * 0.14;
        }
      });

      if (bldgRootGroup) {
        bldgRootGroup.children.forEach(function (ch) {
          if (ch.userData && ch.userData.isSpineCol) {
            ch.visible = !(state.view === 'building' && state.exploded);
          }
        });
      }

      controls.update();
      updateLabelPosition();
      renderer.render(scene, camera);
    }

    function init() {
      if (!canvas3d || typeof window.THREE === 'undefined' || !window.WebGLRenderingContext) {
        enableFallback();
        return;
      }

      var THREE = window.THREE;
      try {
        renderer = new THREE.WebGLRenderer({ canvas: canvas3d, antialias: true, powerPreference: 'high-performance' });
      } catch (err) {
        enableFallback();
        return;
      }

      renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
      renderer.shadowMap.enabled = true;
      renderer.shadowMap.type = THREE.PCFSoftShadowMap;
      renderer.outputEncoding = THREE.sRGBEncoding;

      scene = new THREE.Scene();
      scene.background = new THREE.Color(0xdbe8f8);
      scene.fog = new THREE.Fog(0xdbe8f8, 95, 220);

      camera = new THREE.PerspectiveCamera(42, 1.6, 0.5, 320);
      camera.position.set(-24, 28, 42);

      if (THREE.OrbitControls) {
        controls = new THREE.OrbitControls(camera, canvas3d);
        controls.enableDamping = !prefersReducedMotion();
        controls.dampingFactor = 0.08;
        controls.maxPolarAngle = Math.PI * 0.47;
        controls.minDistance = 16;
        controls.maxDistance = 115;
        controls.target.set(0, 13.5, 0);
      }

      var hemi = new THREE.HemisphereLight(0xf8fbff, 0x64748b, 0.95);
      scene.add(hemi);

      var sun = new THREE.DirectionalLight(0xfff8e7, 1.05);
      sun.position.set(34, 58, 36);
      sun.castShadow = true;
      sun.shadow.mapSize.width = 1024;
      sun.shadow.mapSize.height = 1024;
      sun.shadow.camera.near = 5;
      sun.shadow.camera.far = 160;
      sun.shadow.camera.left = -45;
      sun.shadow.camera.right = 45;
      sun.shadow.camera.top = 45;
      sun.shadow.camera.bottom = -45;
      scene.add(sun);

      var fill = new THREE.DirectionalLight(0xcbdcff, 0.38);
      fill.position.set(-32, 24, -28);
      scene.add(fill);

      // Campus Ground & Jl. Kelapa Dua Raya
      var ground = new THREE.Mesh(
        new THREE.PlaneGeometry(260, 260),
        new THREE.MeshStandardMaterial({ color: 0xe6eef6, roughness: 0.95 })
      );
      ground.rotation.x = -Math.PI / 2;
      ground.receiveShadow = true;
      scene.add(ground);

      var road = new THREE.Mesh(
        new THREE.BoxGeometry(140, 0.12, 9.0),
        new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.9 })
      );
      road.position.set(0, 0.06, 26.5);
      scene.add(road);

      // Mature Pine/Canopy trees around Gedung 2 matching campus greenery
      [[-14, 18, 1.2], [-18, -6, 1.15], [17, 17, 1.25], [18, -11, 1.1], [-9, 10, 0.95], [16, 4, 1.0]].forEach(function (t) {
        scene.add(createPineTree(t[0], t[1], t[2]));
      });

      var b2 = getBuilding('K2');
      if (b2) buildGunadarmaGedung2(b2);

      raycaster = new THREE.Raycaster();
      pointer = new THREE.Vector2();

      canvas3d.addEventListener('pointerdown', function (ev) {
        pointerDownXY = { x: ev.clientX, y: ev.clientY };
      });

      canvas3d.addEventListener('pointermove', function (ev) {
        var rect = canvas3d.getBoundingClientRect();
        pointer.x = ((ev.clientX - rect.left) / rect.width) * 2 - 1;
        pointer.y = -((ev.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);
        var hits = raycaster.intersectObjects(pickMeshes, false);

        var nextFG = hits.length > 0 ? hits[0].object.userData.floorGroup : null;
        if (nextFG !== hoverFloorGroup) {
          hoverFloorGroup = nextFG;
          refreshSlabHighlights();
        }
        if (hover3dTip) {
          if (hoverFloorGroup) {
            var ud = hoverFloorGroup.userData;
            hover3dTip.textContent = state.view === 'campus'
              ? ('Gedung 2 Kampus K • Klik untuk memilih lantai')
              : ('Gedung 2 — Lantai ' + ud.floorNumber + ' (Klik untuk denah 2D)');
            hover3dTip.hidden = false;
            hover3dTip.style.transform = 'translate3d(' + Math.round(ev.clientX - rect.left + 14) + 'px,' + Math.round(ev.clientY - rect.top - 36) + 'px,0)';
            canvas3d.style.cursor = 'pointer';
          } else {
            hover3dTip.hidden = true;
            canvas3d.style.cursor = 'grab';
          }
        }
      });

      canvas3d.addEventListener('pointerleave', function () {
        hoverFloorGroup = null;
        if (hover3dTip) hover3dTip.hidden = true;
        refreshSlabHighlights();
      });

      canvas3d.addEventListener('click', function (ev) {
        var dist = Math.hypot(ev.clientX - pointerDownXY.x, ev.clientY - pointerDownXY.y);
        if (dist > 6 || !hoverFloorGroup) return;
        var ud = hoverFloorGroup.userData;
        if (state.view === 'campus') {
          selectBuilding('K2', 'building');
        } else if (state.view === 'building') {
          selectFloor('K2', ud.floorNumber, 'floor');
        }
      });

      window.addEventListener('resize', handleResize);
      if (window.ResizeObserver && canvas3d.parentElement) {
        new window.ResizeObserver(handleResize).observe(canvas3d.parentElement);
      }

      handleResize();
      syncCameraToState(true);
      refreshSlabHighlights();
      animate();
    }

    return {
      init: init,
      syncCameraToState: syncCameraToState,
      refreshSlabHighlights: refreshSlabHighlights,
      setPaused: function (val) {
        var wasPaused = paused;
        paused = val;
        if (wasPaused && !paused && !fallbackMode) {
          handleResize();
          animate();
        }
      },
      zoomBy: function (factor) {
        if (!camera || !controls) return;
        var offset = camera.position.clone().sub(controls.target).multiplyScalar(factor);
        camera.position.copy(controls.target).add(offset);
        targetCamPos = null;
      }
    };
  })();

  // =========================================================================
  // EVENT WIRING
  // =========================================================================

  modeTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      setView(tab.getAttribute('data-mode-tab'));
    });
  });

  bldgBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var code = btn.getAttribute('data-select-building');
      selectBuilding(code, state.view === 'campus' ? 'building' : state.view);
    });
  });

  navBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      setView(btn.getAttribute('data-map-nav'));
    });
  });

  if (explodeBtn) {
    explodeBtn.addEventListener('click', function () {
      state.exploded = !state.exploded;
      explodeBtn.setAttribute('aria-pressed', state.exploded ? 'true' : 'false');
      explodeBtn.classList.toggle('is-active', state.exploded);
      threeEngine.syncCameraToState();
    });
  }

  if (enter2dBtn) {
    enter2dBtn.addEventListener('click', function () {
      setView('floor');
    });
  }

  var btn3dIn = document.getElementById('map-3d-zoom-in');
  var btn3dOut = document.getElementById('map-3d-zoom-out');
  var btn3dReset = document.getElementById('map-3d-reset');
  if (btn3dIn) btn3dIn.addEventListener('click', function () { threeEngine.zoomBy(0.8); });
  if (btn3dOut) btn3dOut.addEventListener('click', function () { threeEngine.zoomBy(1.25); });
  if (btn3dReset) btn3dReset.addEventListener('click', function () { threeEngine.syncCameraToState(); });

  var btn2dIn = document.getElementById('map-2d-zoom-in');
  var btn2dOut = document.getElementById('map-2d-zoom-out');
  var btn2dReset = document.getElementById('map-2d-reset');
  var btn2dBack3d = document.getElementById('map-2d-back-3d');
  if (btn2dIn) btn2dIn.addEventListener('click', function () { adjust2dZoom(1.22); });
  if (btn2dOut) btn2dOut.addEventListener('click', function () { adjust2dZoom(0.82); });
  if (btn2dReset) btn2dReset.addEventListener('click', resetPanZoom);
  if (btn2dBack3d) btn2dBack3d.addEventListener('click', function () { setView('building'); });

  if (infoClose) {
    infoClose.addEventListener('click', clearRoomSelection);
  }

  threeEngine.init();
  setView(state.view);
})();

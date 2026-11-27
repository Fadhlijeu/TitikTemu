/**
 * TitikTemu — Gunadarma Kampus K 3D & Interactive 2D Indoor Map Engine
 * Self-hosted Three.js WebGL (with 2D Isometric SVG Fallback) + SVG Floor Plan Engine.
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
    view: root.getAttribute('data-initial-view') || 'campus', // 'campus' | 'building' | 'floor'
    buildingCode: root.getAttribute('data-initial-building') || 'K2',
    floorNumber: parseInt(root.getAttribute('data-initial-floor') || '3', 10) || 3,
    selectedRoomCode: root.getAttribute('data-initial-room') || '',
    exploded: false,
    hoveredBuilding: null,
    hoveredFloor: null,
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
      crumbBuilding.textContent = bldg ? bldg.name : state.buildingCode;
    }
    if (crumbSepFloor && crumbFloor) {
      var showFloor = (nextView === 'floor');
      crumbSepFloor.hidden = !showFloor;
      crumbFloor.hidden = !showFloor;
      crumbFloor.textContent = 'Lantai ' + state.floorNumber;
    }

    if (floorDock) {
      floorDock.hidden = (nextView === 'campus');
      if (floorDockTitle && bldg) {
        floorDockTitle.textContent = 'Lantai ' + (bldg.code === 'K1' ? 'Gedung 1' : 'Gedung 2');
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
      var isSketch = fl.source_status === 'reconstructed_from_sketch' || fl.source_status === 'confirmed';
      var isSelected = fl.floor_number === state.floorNumber;
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'map-floor-btn' + (isSelected ? ' is-active' : '');
      btn.setAttribute('role', 'option');
      btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      btn.setAttribute('data-floor-btn', String(fl.floor_number));

      var dotClass = isSketch ? 'map-floor-dot--sketch' : 'map-floor-dot--placeholder';
      var noteShort = isSketch ? 'Sketsa' : (fl.building_id && fl.floor_number === 7 ? 'LEPKOM' : 'Draft');
      btn.innerHTML =
        '<span class="map-floor-num">Lt. ' + fl.floor_number + '</span>' +
        '<span class="map-floor-tag ' + dotClass + '">' + escHtml(noteShort) + '</span>';

      btn.addEventListener('click', function () {
        selectFloor(state.buildingCode, fl.floor_number, state.view === 'campus' ? 'building' : state.view);
      });

      floorListEl.appendChild(btn);
    });
  }

  function selectBuilding(code, targetView) {
    var bldg = getBuilding(code);
    if (!bldg) return;
    state.buildingCode = bldg.code;
    if (state.floorNumber > bldg.floors_count) {
      state.floorNumber = 1;
    }
    if (bldg.code === 'K2' && targetView === 'building' && !root.getAttribute('data-user-picked-floor')) {
      state.floorNumber = 3;
    }
    state.selectedRoomCode = '';
    if (infoDrawer) infoDrawer.hidden = true;
    setView(targetView || 'building');
  }

  function selectFloor(code, floorNum, targetView, roomCodeToSelect) {
    var bldg = getBuilding(code);
    if (!bldg) return;
    state.buildingCode = bldg.code;
    state.floorNumber = Math.max(1, Math.min(bldg.floors_count, parseInt(floorNum, 10) || 1));
    root.setAttribute('data-user-picked-floor', '1');
    if (roomCodeToSelect !== undefined) {
      state.selectedRoomCode = roomCodeToSelect;
    } else {
      state.selectedRoomCode = '';
      if (infoDrawer) infoDrawer.hidden = true;
    }
    setView(targetView || state.view);
  }

  // =========================================================================
  // LEVEL C: DATA-DRIVEN 2D SVG ARCHITECTURAL FLOOR PLAN RENDERER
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
    // Returns leaf line + swing arc SVG path d
    if (d === 'ne') {
      return 'M ' + x + ' ' + y + ' L ' + (x + r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 0 ' + x + ' ' + (y - r) + ' Z';
    }
    if (d === 'nw') {
      return 'M ' + x + ' ' + y + ' L ' + (x - r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 1 ' + x + ' ' + (y - r) + ' Z';
    }
    if (d === 'se') {
      return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y + r) + ' A ' + r + ' ' + r + ' 0 0 0 ' + (x + r) + ' ' + y + ' Z';
    }
    // sw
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
    var stepX = (w - 28) / steps;

    // Divider handrail between flights
    g.appendChild(svgEl('line', {
      x1: x + 22, y1: y + halfH, x2: x + w, y2: y + halfH,
      stroke: '#334155', 'stroke-width': 3
    }));

    // Individual treads (upper + lower flight)
    for (var i = 0; i <= steps; i++) {
      var tx = x + 22 + i * stepX;
      g.appendChild(svgEl('line', {
        x1: tx, y1: y + 4, x2: tx, y2: y + halfH - 5,
        stroke: '#64748b', 'stroke-width': 2
      }));
      g.appendChild(svgEl('line', {
        x1: tx, y1: y + halfH + 5, x2: tx, y2: y + h - 4,
        stroke: '#64748b', 'stroke-width': 2
      }));
    }

    // Directional arrows matching sketch (upper flight right ->, lower flight left <-)
    var upY = y + halfH * 0.5;
    var loY = y + halfH * 1.5;
    g.appendChild(svgEl('line', {
      x1: x + 28, y1: upY, x2: x + w - 12, y2: upY,
      stroke: '#1d4ed8', 'stroke-width': 3, 'marker-end': 'url(#tt-arrow-blue)'
    }));
    g.appendChild(svgEl('line', {
      x1: x + w - 12, y1: loY, x2: x + 28, y2: loY,
      stroke: '#475569', 'stroke-width': 3, 'marker-end': 'url(#tt-arrow-slate)'
    }));
    return g;
  }

  function renderCategoryGlyph(room, geom) {
    var g = svgEl('g', { 'class': 'map-svg-glyph', 'pointer-events': 'none' });
    var cx = geom.x + geom.w / 2;
    var cy = geom.y + geom.h / 2;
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
    } else if (room.category === 'toilet') {
      g.appendChild(svgEl('circle', {
        cx: cx, cy: geom.y + 42, r: 10, fill: 'none', stroke: '#64748b', 'stroke-width': 1.8
      }));
      g.appendChild(svgEl('rect', {
        x: cx - 10, y: geom.y + 56, width: 20, height: 14, rx: 4, fill: 'none', stroke: '#64748b', 'stroke-width': 1.8
      }));
    } else if (room.category === 'auditorium') {
      // Subtle acoustic seating rows arc lines
      for (var r = 1; r <= 4; r++) {
        var ay = geom.y + 95 + r * 68;
        if (ay < geom.y + geom.h - 45) {
          g.appendChild(svgEl('line', {
            x1: geom.x + 65, y1: ay, x2: geom.x + geom.w - 65, y2: ay,
            stroke: '#93c5fd', 'stroke-width': 2, 'stroke-dasharray': '10 6'
          }));
        }
      }
    }
    return g;
  }

  function renderFloorPlan(floorData, roomCodeToSelect) {
    state.currentFloorData = floorData;
    if (!svg2d || !floorData) return;

    var isPlaceholder = floorData.source_status === 'unverified_placeholder';
    if (floorBadge) {
      floorBadge.textContent = floorData.status_label || (isPlaceholder ? 'Placeholder' : 'Direkonstruksi dari Sketsa');
      floorBadge.className = 'status-chip font-mono ' + (isPlaceholder ? 'chip-pending' : 'chip-published');
    }
    if (floorNote) {
      floorNote.textContent = floorData.source_note || '';
    }

    var geom = floorData.geometry || {};
    var fp = geom.footprint || { x: 60, y: 60, w: 880, h: 1080 };

    svg2d.innerHTML = '';
    svg2d.setAttribute('viewBox', '0 0 ' + (floorData.viewbox_w || 1000) + ' ' + (floorData.viewbox_h || 1200));

    // <defs> patterns & arrows
    var defs = svgEl('defs');
    var gridPat = svgEl('pattern', { id: 'tt-cad-grid', width: 40, height: 40, patternUnits: 'userSpaceOnUse' });
    gridPat.appendChild(svgEl('path', { d: 'M 40 0 L 0 0 0 40', fill: 'none', stroke: '#e2e8f0', 'stroke-width': 1 }));
    defs.appendChild(gridPat);

    var hatchPat = svgEl('pattern', { id: 'tt-placeholder-hatch', width: 16, height: 16, patternUnits: 'userSpaceOnUse', patternTransform: 'rotate(45)' });
    hatchPat.appendChild(svgEl('line', { x1: 0, y1: 0, x2: 0, y2: 16, stroke: '#d97706', 'stroke-opacity': '0.16', 'stroke-width': 4 }));
    defs.appendChild(hatchPat);

    var arrowBlue = svgEl('marker', { id: 'tt-arrow-blue', markerWidth: 8, markerHeight: 8, refX: 6, refY: 3, orient: 'auto' });
    arrowBlue.appendChild(svgEl('path', { d: 'M0,0 L0,6 L7,3 z', fill: '#1d4ed8' }));
    defs.appendChild(arrowBlue);

    var arrowSlate = svgEl('marker', { id: 'tt-arrow-slate', markerWidth: 8, markerHeight: 8, refX: 6, refY: 3, orient: 'auto' });
    arrowSlate.appendChild(svgEl('path', { d: 'M0,0 L0,6 L7,3 z', fill: '#475569' }));
    defs.appendChild(arrowSlate);

    svg2d.appendChild(defs);

    var panZoomLayer = svgEl('g', { id: 'map-svg-panzoom' });
    svg2d.appendChild(panZoomLayer);

    // 1. Background drafting sheet + slab shadow
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1200, fill: '#f8fafc', rx: 16 }));
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1200, fill: 'url(#tt-cad-grid)', rx: 16 }));
    panZoomLayer.appendChild(svgEl('rect', {
      x: fp.x + 8, y: fp.y + 10, width: fp.w, height: fp.h,
      fill: 'rgba(11, 19, 36, 0.08)', rx: 4
    }));
    panZoomLayer.appendChild(svgEl('rect', {
      x: fp.x, y: fp.y, width: fp.w, height: fp.h,
      fill: '#ffffff'
    }));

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
      var isSelected = state.selectedRoomCode && state.selectedRoomCode.toLowerCase() === rm.room_code.toLowerCase();
      var roomClass = 'map-svg-room map-svg-room--' + rm.category +
        (rm.status === 'verified_lepkop' ? ' is-lepkop' : '') +
        (rm.status === 'placeholder' ? ' is-placeholder' : '') +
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

      if (rm.status === 'placeholder') {
        g.appendChild(svgEl('rect', {
          x: rg.x, y: rg.y, width: rg.w, height: rg.h,
          fill: 'url(#tt-placeholder-hatch)', 'pointer-events': 'none'
        }));
      }

      g.appendChild(renderCategoryGlyph(rm, rg));

      // Collision-safe centered label
      var cx = rg.x + rg.w / 2;
      var cy = rg.y + rg.h / 2;
      var labelWrapY = (rm.category === 'toilet' && rg.h >= 150) ? (cy + 16) : cy;
      if (rm.category !== 'staircase') {
        var showSub = (rg.w >= 130 && rg.h >= 110);
        g.appendChild(svgEl('text', {
          'class': 'map-room-code-label',
          x: cx,
          y: showSub ? labelWrapY - 8 : labelWrapY + 4,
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

    // 4. Staircase treads & arrows
    var stairsGroup = svgEl('g', { id: 'map-svg-stairs-layer', 'pointer-events': 'none' });
    (geom.stairs || []).forEach(function (st) {
      stairsGroup.appendChild(renderStaircaseSymbol(st));
      stairsGroup.appendChild(svgEl('text', {
        'class': 'map-stair-caption',
        x: st.x + st.w / 2,
        y: st.y + st.h + 18,
        'text-anchor': 'middle'
      }, st.label || 'Tangga'));
    });
    panZoomLayer.appendChild(stairsGroup);

    // 5. Door swing arcs (architectural 'D' indicators)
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

    // 6. Architectural Structural Walls (outer thickness 14, inner thickness 8)
    var wallsGroup = svgEl('g', { id: 'map-svg-walls-layer', 'pointer-events': 'none' });
    wallsGroup.appendChild(svgEl('rect', {
      x: fp.x, y: fp.y, width: fp.w, height: fp.h,
      fill: 'none', stroke: '#0f172a', 'stroke-width': 14
    }));
    (geom.walls || []).forEach(function (w) {
      wallsGroup.appendChild(svgEl('line', {
        x1: w.x1, y1: w.y1, x2: w.x2, y2: w.y2,
        stroke: '#1e293b',
        'stroke-width': w.kind === 'structural' ? 12 : 8,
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

    // 7. North Arrow & Approximation Stamp
    var stampGroup = svgEl('g', { 'pointer-events': 'none' });
    stampGroup.appendChild(svgEl('circle', { cx: 912, cy: 30, r: 16, fill: '#ffffff', stroke: '#cbd5e1', 'stroke-width': 1.5 }));
    stampGroup.appendChild(svgEl('path', { d: 'M912 18 L918 35 L912 31 L906 35 Z', fill: '#1d4ed8' }));
    stampGroup.appendChild(svgEl('text', { x: 888, y: 35, 'text-anchor': 'end', 'class': 'map-stamp-text' },
      isPlaceholder ? 'SKEMATIK PLACEHOLDER (BELUM TERVERIFIKASI)' : 'SKETSA REKONSTRUKSI • PROPORSI APROKSIMATIF'));
    panZoomLayer.appendChild(stampGroup);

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
      var nodes = svg2d.querySelectorAll('.map-svg-room');
      nodes.forEach(function (el) {
        el.classList.toggle('is-selected', el.getAttribute('data-room-code') === room.room_code);
      });
    }

    var fl = state.currentFloorData;
    var bldg = getBuilding(state.buildingCode);

    if (infoCode) infoCode.textContent = room.room_code;
    if (infoCatBadge) infoCatBadge.textContent = room.category_label || room.category;
    if (infoName) infoName.textContent = room.room_name;
    if (infoDesc) infoDesc.textContent = room.description || 'Tidak ada deskripsi tambahan.';
    if (infoBuilding) infoBuilding.textContent = bldg ? bldg.name : state.buildingCode;
    if (infoFloor) infoFloor.textContent = fl ? fl.label : ('Lantai ' + state.floorNumber);
    if (infoCategory) infoCategory.textContent = room.category_label || room.category;

    var statusText = 'Placeholder / Perkiraan';
    if (room.status === 'verified_lepkop') statusText = 'Terkonfirmasi LEPKOM (Posisi Aproksimatif)';
    else if (room.status === 'available') statusText = 'Tersedia (Berdasarkan Sketsa)';
    else if (room.status === 'unknown') statusText = 'ID Placeholder / Status Belum Diketahui';
    if (infoStatus) infoStatus.textContent = statusText;

    if (infoProvenance) {
      infoProvenance.textContent = fl ? fl.source_note : '';
    }
    if (infoBrowseLink) {
      infoBrowseLink.href = browseUrl + '?q=' + encodeURIComponent(bldg && bldg.code === 'K1' ? 'Gedung 1' : 'Gedung 2');
    }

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

  // Pan & Zoom handlers for 2D SVG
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
    var cy = 600;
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
      var ratioY = rect.height ? (1200 / rect.height) : 1;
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
  // LEVEL A & B: THREE.JS 3D SCENE ENGINE (+ GRACEFUL FALLBACK)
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
    var bldgMeshes = [];
    var floorSlabs = [];
    var bldgGroups = {};
    var hoverTarget = null;
    var targetCamPos = null;
    var targetLookAt = null;
    var labelEls = {};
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
        el.addEventListener('keydown', function (ev) {
          if (ev.key === 'Enter' || ev.key === ' ') {
            ev.preventDefault();
            selectBuilding(el.getAttribute('data-iso-building'), 'building');
          }
        });
      });
    }

    function createTree(x, z, scale) {
      var g = new window.THREE.Group();
      var trunk = new window.THREE.Mesh(
        new window.THREE.CylinderGeometry(0.25 * scale, 0.35 * scale, 1.8 * scale, 7),
        new window.THREE.MeshLambertMaterial({ color: 0x6b4f3a })
      );
      trunk.position.y = 0.9 * scale;
      var crown = new window.THREE.Mesh(
        new window.THREE.DodecahedronGeometry(1.4 * scale, 0),
        new window.THREE.MeshLambertMaterial({ color: 0x2f7d5b })
      );
      crown.position.y = 2.6 * scale;
      g.add(trunk, crown);
      g.position.set(x, 0, z);
      return g;
    }

    function buildBuildingMesh(bInfo, posX, posZ) {
      var THREE = window.THREE;
      var group = new THREE.Group();
      group.position.set(posX, 0, posZ);

      var w = bInfo.code === 'K1' ? 14.5 : 16.0;
      var d = bInfo.code === 'K1' ? 17.0 : 19.5;
      var baseSlabH = 1.6;
      var floors = bInfo.floors || [];

      // Podium apron
      var plinth = new THREE.Mesh(
        new THREE.BoxGeometry(w + 2.4, 0.6, d + 2.4),
        new THREE.MeshLambertMaterial({ color: 0xdbe3ee })
      );
      plinth.position.y = 0.3;
      plinth.receiveShadow = true;
      group.add(plinth);

      // Vertical elevator/stair core spine visible during Exploded View
      var coreHeight = floors.length * (baseSlabH + 0.12);
      var core = new THREE.Mesh(
        new THREE.BoxGeometry(3.8, coreHeight, 4.4),
        new THREE.MeshLambertMaterial({ color: 0x475569, transparent: true, opacity: 0.72 })
      );
      core.position.set(-w * 0.25, coreHeight * 0.5 + 0.6, -d * 0.28);
      core.userData.isCore = true;
      core.userData.baseHeight = coreHeight;
      group.add(core);

      // Entrance canopy
      var canopy = new THREE.Mesh(
        new THREE.BoxGeometry(6.4, 0.38, 3.0),
        new THREE.MeshLambertMaterial({ color: bInfo.code === 'K2' ? 0xfacc15 : 0x1d4ed8 })
      );
      canopy.position.set(0, 2.2, d / 2 + 1.5);
      group.add(canopy);

      var slabGeo = new THREE.BoxGeometry(w, baseSlabH, d);
      var edgeGeo = new THREE.EdgesGeometry(slabGeo);

      floors.forEach(function (fl, idx) {
        var isSketch = fl.source_status === 'reconstructed_from_sketch';
        var isSelectedFloor = (state.buildingCode === bInfo.code && state.floorNumber === fl.floor_number);
        var defaultColor = bInfo.code === 'K2'
          ? (isSketch ? 0xf8fafc : 0xdde5f0)
          : 0xe6edf6;
        if (isSelectedFloor) defaultColor = 0xfef08a;

        var mat = new THREE.MeshLambertMaterial({
          color: defaultColor,
          transparent: !isSketch && bInfo.code === 'K2',
          opacity: (!isSketch && bInfo.code === 'K2') ? 0.86 : 1.0
        });
        var slab = new THREE.Mesh(slabGeo, mat);
        var baseY = 0.6 + idx * (baseSlabH + 0.16) + baseSlabH / 2;
        slab.position.set(0, baseY, 0);
        slab.castShadow = true;
        slab.receiveShadow = true;

        // Crisp architectural floor edge
        var edgeMat = new THREE.LineBasicMaterial({
          color: isSketch ? 0x1e40af : 0x64748b,
          transparent: true,
          opacity: isSketch ? 0.55 : 0.35
        });
        slab.add(new THREE.LineSegments(edgeGeo, edgeMat));

        // Window spandrel accent ribbon front/back
        var ribbon = new THREE.Mesh(
          new THREE.BoxGeometry(w + 0.08, 0.38, d + 0.08),
          new THREE.MeshLambertMaterial({ color: bInfo.code === 'K2' ? 0x1e3a8a : 0x2b549e })
        );
        ribbon.position.y = -baseSlabH * 0.18;
        slab.add(ribbon);

        slab.userData = {
          buildingCode: bInfo.code,
          buildingName: bInfo.name,
          floorNumber: fl.floor_number,
          isSketch: isSketch,
          baseY: baseY,
          idx: idx,
          baseColor: isSketch ? (bInfo.code === 'K2' ? 0xf8fafc : 0xe6edf6) : 0xdde5f0
        };

        group.add(slab);
        bldgMeshes.push(slab);
        floorSlabs.push(slab);
      });

      // Rooftop mechanical crown
      var roofTopY = 0.6 + floors.length * (baseSlabH + 0.16);
      var parapet = new THREE.Mesh(
        new THREE.BoxGeometry(w * 0.52, 1.1, d * 0.48),
        new THREE.MeshLambertMaterial({ color: 0x0f2557 })
      );
      parapet.position.set(0, roofTopY + 0.55, -1.5);
      parapet.userData.isCrown = true;
      parapet.userData.baseY = roofTopY + 0.55;
      parapet.userData.floorCount = floors.length;
      group.add(parapet);

      bldgGroups[bInfo.code] = group;
      scene.add(group);
      return group;
    }

    function createBuildingHtmlLabel(bInfo) {
      if (!labelsLayer) return;
      var el = document.createElement('button');
      el.type = 'button';
      el.className = 'map-3d-tag';
      el.innerHTML = '<strong>' + escHtml(bInfo.code === 'K1' ? 'Gedung 1' : 'Gedung 2') + '</strong><span>' + bInfo.floors_count + ' Lt</span>';
      el.addEventListener('click', function () {
        selectBuilding(bInfo.code, 'building');
      });
      labelsLayer.appendChild(el);
      labelEls[bInfo.code] = { el: el, building: bInfo };
    }

    function updateLabels() {
      if (!camera || !canvas3d || !labelsLayer) return;
      var width = canvas3d.clientWidth;
      var height = canvas3d.clientHeight;
      if (!width || !height) return;

      labelsLayer.hidden = (state.view !== 'campus');
      if (state.view !== 'campus') return;

      Object.keys(labelEls).forEach(function (code) {
        var entry = labelEls[code];
        var grp = bldgGroups[code];
        if (!grp) return;
        var floorsLen = (entry.building.floors || []).length || 8;
        var worldPos = new window.THREE.Vector3(grp.position.x, floorsLen * 1.8 + 4.5, grp.position.z);
        worldPos.project(camera);
        if (worldPos.z > 1) {
          entry.el.hidden = true;
          return;
        }
        entry.el.hidden = false;
        var px = Math.max(70, Math.min(width - 70, (worldPos.x * 0.5 + 0.5) * width));
        var py = Math.max(46, Math.min(height - 24, (-worldPos.y * 0.5 + 0.5) * height));
        entry.el.style.transform = 'translate3d(' + Math.round(px) + 'px,' + Math.round(py) + 'px,0) translate(-50%, -100%)';
      });
    }

    function refreshSlabHighlights() {
      floorSlabs.forEach(function (slab) {
        var ud = slab.userData;
        var isActiveFloor = (state.view === 'building' && ud.buildingCode === state.buildingCode && ud.floorNumber === state.floorNumber);
        var isHoveredBldg = (state.view === 'campus' && hoverTarget && hoverTarget.userData.buildingCode === ud.buildingCode);
        var isHoveredSlab = (state.view === 'building' && hoverTarget === slab);

        if (isActiveFloor) {
          slab.material.color.setHex(0xfacc15);
          slab.material.opacity = 1;
        } else if (isHoveredSlab || isHoveredBldg) {
          slab.material.color.setHex(0x93c5fd);
          slab.material.opacity = 1;
        } else {
          slab.material.color.setHex(ud.baseColor);
          slab.material.opacity = (!ud.isSketch && ud.buildingCode === 'K2') ? 0.86 : 1.0;
        }
      });
    }

    function syncCameraToState(instant) {
      if (fallbackMode || !camera || !controls || !window.THREE) return;
      var THREE = window.THREE;
      var portraitScale = (camera.aspect && camera.aspect < 1.05) ? Math.min(1.85, 1.32 / Math.max(0.55, camera.aspect)) : 1.0;
      if (state.view === 'campus') {
        targetCamPos = new THREE.Vector3(0, 32 * (0.9 + portraitScale * 0.15), 54 * portraitScale);
        targetLookAt = new THREE.Vector3(0, 8, 0);
      } else {
        var grp = bldgGroups[state.buildingCode];
        var bldg = getBuilding(state.buildingCode);
        var midH = bldg ? (bldg.floors_count * (state.exploded ? 1.45 : 0.88)) : 10;
        var gx = grp ? grp.position.x : 0;
        var gz = grp ? grp.position.z : 0;
        targetCamPos = new THREE.Vector3(gx + 22 * portraitScale, midH + 14 * portraitScale, gz + 30 * portraitScale);
        targetLookAt = new THREE.Vector3(gx, midH, gz);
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

      // Camera glide tween
      if (targetCamPos && targetLookAt) {
        camera.position.lerp(targetCamPos, 0.09);
        controls.target.lerp(targetLookAt, 0.09);
        if (camera.position.distanceTo(targetCamPos) < 0.15) {
          targetCamPos = null;
          targetLookAt = null;
        }
      }

      // Exploded floor stack interpolation
      var gapAdd = (state.view === 'building' && state.exploded) ? 1.45 : 0;
      floorSlabs.forEach(function (slab) {
        var ud = slab.userData;
        var activeGap = (ud.buildingCode === state.buildingCode) ? gapAdd : 0;
        var goalY = ud.baseY + ud.idx * activeGap;
        if (prefersReducedMotion()) {
          slab.position.y = goalY;
        } else {
          slab.position.y += (goalY - slab.position.y) * 0.14;
        }
      });

      Object.keys(bldgGroups).forEach(function (code) {
        var activeGap = (state.view === 'building' && state.exploded && code === state.buildingCode) ? gapAdd : 0;
        bldgGroups[code].children.forEach(function (child) {
          if (child.userData.isCrown) {
            var goalCrownY = child.userData.baseY + Math.max(0, (child.userData.floorCount - 1)) * activeGap;
            child.position.y += (goalCrownY - child.position.y) * 0.14;
          }
        });
      });

      controls.update();
      updateLabels();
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
      scene.background = new THREE.Color(0xdbe7f7);
      scene.fog = new THREE.Fog(0xdbe7f7, 90, 210);

      camera = new THREE.PerspectiveCamera(42, 1.6, 0.5, 300);
      camera.position.set(0, 32, 54);

      if (THREE.OrbitControls) {
        controls = new THREE.OrbitControls(camera, canvas3d);
        controls.enableDamping = !prefersReducedMotion();
        controls.dampingFactor = 0.08;
        controls.maxPolarAngle = Math.PI * 0.46;
        controls.minDistance = 16;
        controls.maxDistance = 115;
        controls.target.set(0, 8, 0);
      }

      // Lighting (architectural daylight)
      var hemi = new THREE.HemisphereLight(0xf8fbff, 0x64748b, 0.92);
      scene.add(hemi);

      var sun = new THREE.DirectionalLight(0xfff7e6, 0.95);
      sun.position.set(36, 56, 38);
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

      // Campus Site Ground & Pathways (Jl. Kelapa Dua Raya No. 93)
      var ground = new THREE.Mesh(
        new THREE.PlaneGeometry(240, 240),
        new THREE.MeshLambertMaterial({ color: 0xe6edf5 })
      );
      ground.rotation.x = -Math.PI / 2;
      ground.receiveShadow = true;
      scene.add(ground);

      var lotPlaza = new THREE.Mesh(
        new THREE.BoxGeometry(70, 0.14, 42),
        new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
      );
      lotPlaza.position.set(0, 0.07, 2);
      lotPlaza.receiveShadow = true;
      scene.add(lotPlaza);

      // Access road strip along front boundary
      var road = new THREE.Mesh(
        new THREE.BoxGeometry(110, 0.1, 8.5),
        new THREE.MeshLambertMaterial({ color: 0x334155 })
      );
      road.position.set(0, 0.05, 29.5);
      scene.add(road);

      // Connecting campus walkway between Gedung 1 & Gedung 2
      var walkway = new THREE.Mesh(
        new THREE.BoxGeometry(14, 0.16, 6),
        new THREE.MeshLambertMaterial({ color: 0xcbd5e1 })
      );
      walkway.position.set(0, 0.1, 6);
      scene.add(walkway);

      // Perimeter campus greenery
      [[-32, 16, 1.1], [-34, -8, 1.0], [34, 15, 1.15], [35, -9, 0.95], [0, 19, 0.9]].forEach(function (t) {
        scene.add(createTree(t[0], t[2] > 0 ? t[1] : t[1], t[2]));
      });

      // Buildings K1 & K2 from DB overview
      var list = overview.buildings || [];
      list.forEach(function (b) {
        var px = b.code === 'K1' ? -15.5 : 15.5;
        var pz = b.code === 'K1' ? 1.5 : 0;
        buildBuildingMesh(b, px, pz);
        createBuildingHtmlLabel(b);
      });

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
        var hits = raycaster.intersectObjects(bldgMeshes, false);

        var nextHover = hits.length > 0 ? hits[0].object : null;
        if (state.view === 'building' && nextHover && nextHover.userData.buildingCode !== state.buildingCode) {
          nextHover = null;
        }
        if (nextHover !== hoverTarget) {
          hoverTarget = nextHover;
          refreshSlabHighlights();
        }
        if (hover3dTip) {
          if (hoverTarget) {
            var ud = hoverTarget.userData;
            hover3dTip.textContent = state.view === 'campus'
              ? (ud.buildingName + ' • Klik untuk menjelajah')
              : (ud.buildingName + ' — Lantai ' + ud.floorNumber + ' (Klik untuk denah 2D)');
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
        hoverTarget = null;
        if (hover3dTip) hover3dTip.hidden = true;
        refreshSlabHighlights();
      });

      canvas3d.addEventListener('click', function (ev) {
        var dist = Math.hypot(ev.clientX - pointerDownXY.x, ev.clientY - pointerDownXY.y);
        if (dist > 6) return; // drag orbit, not click
        if (!hoverTarget) return;
        var ud = hoverTarget.userData;
        if (state.view === 'campus') {
          selectBuilding(ud.buildingCode, 'building');
        } else if (state.view === 'building') {
          selectFloor(ud.buildingCode, ud.floorNumber, 'floor');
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

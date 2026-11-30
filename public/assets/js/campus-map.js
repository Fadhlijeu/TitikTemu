/**
 * TitikTemu — Gunadarma Kampus K Gedung 2 3D & Interactive 2D Indoor Map Engine
 * - Fixed-distance OrbitControls (drag & rotate only) framed around the complete Inverted-L Gedung 2
 * - Click any 3D floor -> smooth slice & overhead fly transition with embedded 2D scheme in 3D -> 2D SVG Floor Plan
 * - Return to 3D restores all floors and glides back to fixed initial hero POV
 * - 2D SVG renderer includes West staircase glass bay, North corridor lift glass, continuous walls, compass rose, East skybridges (Lt 3 & 6)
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
    view: root.getAttribute('data-initial-view') || 'building', // 'building' | 'floor'
    buildingCode: 'K2',
    floorNumber: parseInt(root.getAttribute('data-initial-floor') || '3', 10) || 3,
    selectedRoomCode: root.getAttribute('data-initial-room') || '',
    exploded: false,
    flyTimer: null,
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
  var crumbBuilding = document.getElementById('map-crumb-building');
  var crumbSepFloor = document.getElementById('map-crumb-sep-floor');
  var crumbFloor = document.getElementById('map-crumb-floor');
  var floorDock = document.getElementById('map-floor-dock');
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
    if (flNum === 6 || flNum === 3) return 'Jemb.';
    if (flNum === 2) return 'Atrium';
    if (flNum === 1) return 'Lobi';
    return 'Kelas';
  }

  function fetchFloorData(buildingCode, floorNumber, callback) {
    var key = buildingCode + '-' + floorNumber;
    if (state.floorCache[key]) {
      callback(state.floorCache[key]);
      return;
    }
    fetch(apiUrl + '?action=floor&building=' + encodeURIComponent(buildingCode) + '&floor=' + encodeURIComponent(String(floorNumber)))
      .then(function (resp) { return resp.json(); })
      .then(function (payload) {
        if (payload && payload.ok && payload.floor) {
          state.floorCache[key] = payload.floor;
          callback(payload.floor);
        }
      })
      .catch(function () {
        if (state.currentFloorData) callback(state.currentFloorData);
      });
  }

  // =========================================================================
  // LEVEL SWITCHING & CINEMATIC 3D -> 2D FLOOR FLY TRANSITION
  // =========================================================================

  function setView(nextView, skipCameraReset) {
    if (state.flyTimer) {
      clearTimeout(state.flyTimer);
      state.flyTimer = null;
    }

    state.view = nextView;

    modeTabs.forEach(function (btn) {
      var active = btn.getAttribute('data-mode-tab') === nextView;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    if (crumbBuilding) {
      crumbBuilding.hidden = false;
      crumbBuilding.textContent = 'Gedung 2';
    }
    if (crumbSepFloor && crumbFloor) {
      var showFloor = (nextView === 'floor');
      crumbSepFloor.hidden = !showFloor;
      crumbFloor.hidden = !showFloor;
      crumbFloor.textContent = 'Lantai ' + state.floorNumber;
    }

    if (floorDock) floorDock.hidden = false;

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
    if (panel2d) {
      panel2d.hidden = !is2D;
      panel2d.classList.toggle('is-active-panel', is2D);
    }

    renderFloorDock();

    if (is2D) {
      threeEngine.setPaused(true);
      fetchFloorData(state.buildingCode, state.floorNumber, function (flData) {
        renderFloorPlan(flData, state.selectedRoomCode);
      });
    } else {
      threeEngine.clearFloorCut();
      threeEngine.setPaused(false);
      if (!skipCameraReset) {
        threeEngine.syncCameraToFixedPOV(false);
      }
    }
  }

  function enterFloorWithTransition(floorNum, roomCodeToSelect) {
    var bldg = getBuilding(state.buildingCode);
    var maxFl = bldg ? bldg.floors_count : 12;
    state.floorNumber = Math.max(1, Math.min(maxFl, parseInt(floorNum, 10) || 1));
    state.selectedRoomCode = roomCodeToSelect || '';
    if (!roomCodeToSelect && infoDrawer) infoDrawer.hidden = true;

    renderFloorDock();

    // Instant switch when reduced motion is active or WebGL fallback is enabled
    if (prefersReducedMotion() || threeEngine.isFallback() || state.view === 'floor') {
      setView('floor', true);
      return;
    }

    // Fetch floor data to draw live 2D scheme directly onto the sliced 3D slab during camera fly-over!
    if (state.flyTimer) {
      clearTimeout(state.flyTimer);
      state.flyTimer = null;
    }

    fetchFloorData(state.buildingCode, state.floorNumber, function (flData) {
      threeEngine.flyOverheadToFloor(state.floorNumber, flData);
      state.flyTimer = setTimeout(function () {
        state.flyTimer = null;
        setView('floor', true);
      }, 620);
    });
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
        if (state.view === 'floor') {
          enterFloorWithTransition(fl.floor_number, '');
        } else {
          state.floorNumber = fl.floor_number;
          if (enter2dBtn) enter2dBtn.textContent = 'Buka Denah Lantai ' + state.floorNumber + ' \u2192';
          renderFloorDock();
          threeEngine.refreshSlabHighlights();
        }
      });

      floorListEl.appendChild(btn);
    });
  }

  // =========================================================================
  // LEVEL C: INVERTED-L 2D ARCHITECTURAL SVG FLOOR PLAN RENDERER
  // =========================================================================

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
    if (d === 'wnw') {
      return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y - r) + ' A ' + r + ' ' + r + ' 0 0 0 ' + (x - r) + ' ' + y + ' Z';
    }
    if (d === 'ene') {
      return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y - r) + ' A ' + r + ' ' + r + ' 0 0 1 ' + (x + r) + ' ' + y + ' Z';
    }
    if (d === 'sse') {
      return 'M ' + x + ' ' + y + ' L ' + (x + r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 1 ' + x + ' ' + (y + r) + ' Z';
    }
    if (d === 'ssw') {
      return 'M ' + x + ' ' + y + ' L ' + (x - r) + ' ' + y + ' A ' + r + ' ' + r + ' 0 0 0 ' + x + ' ' + (y + r) + ' Z';
    }
    return 'M ' + x + ' ' + y + ' L ' + x + ' ' + (y + r) + ' A ' + r + ' ' + r + ' 0 0 1 ' + (x - r) + ' ' + y + ' Z';
  }

  function renderStaircaseSymbol(stair) {
    var g = svgEl('g', { 'class': 'map-svg-stair', 'pointer-events': 'none' });
    var x = stair.x + 6;
    var y = stair.y + 6;
    var w = stair.w - 12;
    var h = stair.h - 12;
    var isVertical = (stair.orient === 'v');

    g.appendChild(svgEl('rect', {
      x: x, y: y, width: w, height: h, rx: 6,
      fill: '#e2e8f0', stroke: '#64748b', 'stroke-width': 2
    }));

    if (isVertical) {
      // South-East Secondary Staircase: North-South treads matching diagram
      var cols = stair.steps || 8;
      var colW = (w - 8) / cols;
      for (var c = 0; c < cols; c++) {
        var cxPos = x + 4 + c * colW;
        var vFill = (c % 2 === 0) ? '#f8fafc' : '#edf2f7';
        g.appendChild(svgEl('rect', {
          x: cxPos, y: y + 4, width: colW, height: h / 2 - 7,
          fill: vFill, stroke: '#94a3b8', 'stroke-width': 1
        }));
        g.appendChild(svgEl('rect', {
          x: cxPos, y: y + h / 2 + 3, width: colW, height: h / 2 - 7,
          fill: vFill, stroke: '#94a3b8', 'stroke-width': 1
        }));
      }
      g.appendChild(svgEl('rect', {
        x: x + 4, y: y + h / 2 - 3, width: w - 8, height: 6, rx: 3, fill: '#334155'
      }));
      return g;
    }

    var halfH = h / 2;
    var turnW = 52;
    var flightX = x + turnW;
    var flightW = w - turnW - 4;
    var steps = stair.steps || 9;
    var stepX = flightW / steps;

    for (var i = 0; i < steps; i++) {
      var tx = flightX + i * stepX;
      var fillEven = (i % 2 === 0) ? '#f8fafc' : '#edf2f7';
      g.appendChild(svgEl('rect', {
        x: tx, y: y + 4, width: stepX, height: halfH - 9,
        fill: fillEven, stroke: '#94a3b8', 'stroke-width': 1
      }));
      g.appendChild(svgEl('rect', {
        x: tx, y: y + halfH + 5, width: stepX, height: halfH - 9,
        fill: fillEven, stroke: '#94a3b8', 'stroke-width': 1
      }));
    }

    // Center divider balustrade & landing U-turn arc
    g.appendChild(svgEl('rect', {
      x: flightX, y: y + halfH - 4, width: flightW, height: 8, rx: 4,
      fill: '#334155'
    }));
    g.appendChild(svgEl('path', {
      d: 'M ' + (flightX + 18) + ' ' + (y + halfH * 0.5) + ' Q ' + (x + 28) + ' ' + (y + halfH) + ' ' + (flightX + 18) + ' ' + (y + halfH * 1.5),
      fill: 'none', stroke: '#1d4ed8', 'stroke-width': 2.4, 'stroke-dasharray': '4 3'
    }));

    // Directional flow arrows
    var upY = y + halfH * 0.5;
    var loY = y + halfH * 1.5;
    g.appendChild(svgEl('line', {
      x1: flightX + 14, y1: upY, x2: x + w - 10, y2: upY,
      stroke: '#1d4ed8', 'stroke-width': 2.8, 'marker-end': 'url(#tt-arrow-blue)'
    }));
    g.appendChild(svgEl('line', {
      x1: x + w - 10, y1: loY, x2: flightX + 14, y2: loY,
      stroke: '#475569', 'stroke-width': 2.8, 'marker-end': 'url(#tt-arrow-slate)'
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
      if (geom.h < 120) {
        return g;
      }
      var rawGender = (room.metadata && room.metadata.gender) ? String(room.metadata.gender).toLowerCase() : '';
      var isFemale = rawGender === 'female' || room.room_name.toLowerCase().indexOf('wanita') !== -1;
      var genderKey = isFemale ? 'female' : 'male';
      var glyphColor = isFemale ? '#be185d' : '#1d4ed8';
      var glyphFill = isFemale ? '#fce7f3' : '#dbeafe';
      var tg = svgEl('g', { 'data-toilet-gender': genderKey });

      // Crisp architectural Male / Female human figure + Mars/Venus symbol
      tg.appendChild(svgEl('circle', {
        cx: cx, cy: geom.y + 38, r: 9.5,
        fill: glyphFill, stroke: glyphColor, 'stroke-width': 2.2
      }));

      if (isFemale) {
        // Female dress / A-line skirt silhouette + legs
        tg.appendChild(svgEl('path', {
          d: 'M ' + (cx - 7) + ' ' + (geom.y + 50)
            + ' L ' + (cx + 7) + ' ' + (geom.y + 50)
            + ' L ' + (cx + 15) + ' ' + (geom.y + 74)
            + ' L ' + (cx - 15) + ' ' + (geom.y + 74) + ' Z',
          fill: glyphFill, stroke: glyphColor, 'stroke-width': 2.1, 'stroke-linejoin': 'round'
        }));
        tg.appendChild(svgEl('line', {
          x1: cx - 5, y1: geom.y + 74, x2: cx - 5, y2: geom.y + 88,
          stroke: glyphColor, 'stroke-width': 2.4, 'stroke-linecap': 'round'
        }));
        tg.appendChild(svgEl('line', {
          x1: cx + 5, y1: geom.y + 74, x2: cx + 5, y2: geom.y + 88,
          stroke: glyphColor, 'stroke-width': 2.4, 'stroke-linecap': 'round'
        }));
        // Venus symbol (female cross below ring) at top-right
        var fx = cx + 22;
        var fy = geom.y + 36;
        tg.appendChild(svgEl('circle', {
          cx: fx, cy: fy, r: 5.5, fill: 'none', stroke: glyphColor, 'stroke-width': 2
        }));
        tg.appendChild(svgEl('line', {
          x1: fx, y1: fy + 5.5, x2: fx, y2: fy + 15, stroke: glyphColor, 'stroke-width': 2
        }));
        tg.appendChild(svgEl('line', {
          x1: fx - 4.5, y1: fy + 10.5, x2: fx + 4.5, y2: fy + 10.5, stroke: glyphColor, 'stroke-width': 2
        }));
      } else {
        // Male rectangular torso / shoulders + trouser legs
        tg.appendChild(svgEl('rect', {
          x: cx - 10, y: geom.y + 50, width: 20, height: 21, rx: 4,
          fill: glyphFill, stroke: glyphColor, 'stroke-width': 2.1
        }));
        tg.appendChild(svgEl('line', {
          x1: cx - 5, y1: geom.y + 71, x2: cx - 5, y2: geom.y + 88,
          stroke: glyphColor, 'stroke-width': 2.6, 'stroke-linecap': 'round'
        }));
        tg.appendChild(svgEl('line', {
          x1: cx + 5, y1: geom.y + 71, x2: cx + 5, y2: geom.y + 88,
          stroke: glyphColor, 'stroke-width': 2.6, 'stroke-linecap': 'round'
        }));
        // Mars symbol (male arrow up-right) at top-right
        var mx = cx + 22;
        var my = geom.y + 42;
        tg.appendChild(svgEl('circle', {
          cx: mx, cy: my, r: 5.5, fill: 'none', stroke: glyphColor, 'stroke-width': 2
        }));
        tg.appendChild(svgEl('path', {
          d: 'M ' + (mx + 4) + ' ' + (my - 4) + ' L ' + (mx + 11) + ' ' + (my - 11)
            + ' M ' + (mx + 5.5) + ' ' + (my - 11) + ' L ' + (mx + 11) + ' ' + (my - 11)
            + ' L ' + (mx + 11) + ' ' + (my - 5.5),
          fill: 'none', stroke: glyphColor, 'stroke-width': 2, 'stroke-linecap': 'round', 'stroke-linejoin': 'round'
        }));
      }

      g.appendChild(tg);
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
    var cx = 232;
    var cy = 740;
    cg.appendChild(svgEl('circle', {
      cx: cx, cy: cy, r: 52,
      fill: '#ffffff', stroke: '#94a3b8', 'stroke-width': 2
    }));
    cg.appendChild(svgEl('circle', {
      cx: cx, cy: cy, r: 44,
      fill: 'none', stroke: '#cbd5e1', 'stroke-width': 1.2, 'stroke-dasharray': '4 3'
    }));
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

    // 1. Site drafting background + Tanah Kosong Southwest + Inverted-L Building Slab
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1240, fill: '#f8fafc', rx: 16 }));
    panZoomLayer.appendChild(svgEl('rect', { x: 0, y: 0, width: 1000, height: 1240, fill: 'url(#tt-cad-grid)', rx: 16 }));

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
      if (rm.category !== 'staircase' && !(rm.metadata && rm.metadata.bridge)) {
        var showSub = (rg.w >= 120 && rg.h >= 90);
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

    // 4. Upgraded Staircase Treads, Labels (positioned cleanly so never overlaps Kaca Tangga!), & Dashed Void Railings
    var stairsGroup = svgEl('g', { id: 'map-svg-stairs-layer', 'pointer-events': 'none' });
    (geom.stairs || []).forEach(function (st) {
      stairsGroup.appendChild(renderStaircaseSymbol(st));
      if (st.orient === 'v') {
        stairsGroup.appendChild(svgEl('text', {
          'class': 'map-stair-caption',
          x: st.x - 45,
          y: st.y + st.h - 24,
          'text-anchor': 'middle'
        }, 'Tangga'));
        stairsGroup.appendChild(svgEl('text', {
          'class': 'map-stair-caption',
          x: st.x - 45,
          y: st.y + st.h - 10,
          'text-anchor': 'middle'
        }, 'Tenggara'));
      } else {
        // Place "Tangga Barat" inside left landing space cleanly away from South Kaca Tangga!
        stairsGroup.appendChild(svgEl('text', {
          'class': 'map-stair-caption',
          x: st.x + 28,
          y: st.y + st.h / 2 + 4,
          'text-anchor': 'middle',
          transform: 'rotate(-90 ' + (st.x + 28) + ' ' + (st.y + st.h / 2) + ')'
        }, st.label || 'Tangga Barat'));
      }
    });
    panZoomLayer.appendChild(stairsGroup);

    // 4a. Open East Bridge Overlay (Arah Jembatan on Lantai 3 & Lantai 6 painted crisp OVER rooms layer!)
    if (geom.skybridge) {
      var sb = geom.skybridge;
      var sbGroup = svgEl('g', { 'class': 'map-svg-bridge', 'pointer-events': 'none' });
      sbGroup.appendChild(svgEl('rect', {
        x: 745, y: sb.y, width: (sb.x - 745) + sb.w, height: sb.h,
        fill: '#e0f2fe', 'fill-opacity': '0.55'
      }));
      sbGroup.appendChild(svgEl('line', {
        x1: 745, y1: sb.y, x2: sb.x + sb.w, y2: sb.y,
        stroke: '#0f172a', 'stroke-width': 10, 'stroke-linecap': 'square'
      }));
      sbGroup.appendChild(svgEl('line', {
        x1: 745, y1: sb.y + sb.h, x2: sb.x + sb.w, y2: sb.y + sb.h,
        stroke: '#0f172a', 'stroke-width': 10, 'stroke-linecap': 'square'
      }));
      sbGroup.appendChild(svgEl('line', {
        x1: sb.x + sb.w, y1: sb.y + 4, x2: sb.x + sb.w, y2: sb.y + sb.h - 4,
        stroke: '#0284c7', 'stroke-width': 3, 'stroke-dasharray': '7 5'
      }));

      // Twin stylized East-pointing arrows matching "ARAH JEMBATAN" schematic
      [sb.y + 52, sb.y + sb.h - 52].forEach(function (ay) {
        sbGroup.appendChild(svgEl('path', {
          d: 'M 835 ' + (ay - 9) + ' L 892 ' + (ay - 9) + ' L 892 ' + (ay - 17)
            + ' L 916 ' + ay + ' L 892 ' + (ay + 17) + ' L 892 ' + (ay + 9)
            + ' L 835 ' + (ay + 9) + ' Z',
          fill: '#0284c7', stroke: '#0f172a', 'stroke-width': 1.5, 'stroke-linejoin': 'round'
        }));
      });

      sbGroup.appendChild(svgEl('text', {
        x: 868, y: sb.y + sb.h / 2 + 5,
        'text-anchor': 'middle', 'class': 'map-bridge-label'
      }, sb.label || 'ARAH JEMBATAN'));
      panZoomLayer.appendChild(sbGroup);
    }

    // 4b. Lantai 2 Dashed Guardrail / Pagar Void Atrium separating Selasar from Lobby overlook
    var railingsGroup = svgEl('g', { id: 'map-svg-railings-layer', 'pointer-events': 'none' });
    (geom.railings || []).forEach(function (rl) {
      railingsGroup.appendChild(svgEl('line', {
        x1: rl.x1, y1: rl.y1, x2: rl.x2, y2: rl.y2,
        stroke: '#475569',
        'stroke-width': 6,
        'stroke-dasharray': '14 9',
        'stroke-linecap': 'round',
        'class': 'map-svg-railing'
      }));
      railingsGroup.appendChild(svgEl('line', {
        x1: rl.x1, y1: rl.y1, x2: rl.x2, y2: rl.y2,
        stroke: '#94a3b8',
        'stroke-width': 2,
        'stroke-dasharray': '14 9',
        'stroke-linecap': 'round'
      }));
      if (rl.label) {
        var rmx = (rl.x1 + rl.x2) / 2 - 14;
        var rmy = (rl.y1 + rl.y2) / 2;
        railingsGroup.appendChild(svgEl('text', {
          x: rmx, y: rmy,
          'text-anchor': 'middle',
          transform: 'rotate(-90 ' + rmx + ' ' + rmy + ')',
          'class': 'map-glass-label'
        }, rl.label));
      }
    });
    panZoomLayer.appendChild(railingsGroup);

    // 5. Door swing arcs ('D') + subtle continuous wall jamb threshold lintels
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

    // 7. Architectural Curtain Glass & Classroom Perimeter Windows
    (geom.windows || []).forEach(function (win) {
      var wLabel = (typeof win.label === 'string') ? win.label : (win.orient === 'h' ? 'Kaca Utara' : 'Kaca Tangga');
      wallsGroup.appendChild(svgEl('line', {
        x1: win.x1, y1: win.y1, x2: win.x2, y2: win.y2,
        stroke: '#0284c7',
        'stroke-width': 11,
        'stroke-linecap': 'butt',
        'class': 'map-svg-window'
      }));
      wallsGroup.appendChild(svgEl('line', {
        x1: win.x1, y1: win.y1, x2: win.x2, y2: win.y2,
        stroke: '#bae6fd',
        'stroke-width': 5.5,
        'stroke-linecap': 'butt'
      }));
      wallsGroup.appendChild(svgEl('line', {
        x1: win.x1, y1: win.y1, x2: win.x2, y2: win.y2,
        stroke: '#f0f9ff',
        'stroke-width': 2,
        'stroke-dasharray': '14 4',
        'stroke-linecap': 'butt'
      }));
      if (wLabel) {
        if (win.orient === 'h') {
          var labelY = win.side === 'south' ? (win.y1 + 24) : (win.y1 - 16);
          wallsGroup.appendChild(svgEl('text', {
            x: (win.x1 + win.x2) / 2, y: labelY,
            'text-anchor': 'middle', 'class': 'map-glass-label'
          }, wLabel));
        } else {
          var sideX = win.side === 'east' ? (win.x1 + 16) : (win.x1 - 14);
          var midY = (win.y1 + win.y2) / 2;
          wallsGroup.appendChild(svgEl('text', {
            x: sideX, y: midY,
            'text-anchor': 'middle',
            transform: 'rotate(-90 ' + sideX + ' ' + midY + ')',
            'class': 'map-glass-label'
          }, wLabel));
        }
      }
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

    // 8. Architectural Compass Rose (U / S / B / T)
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
            enterFloorWithTransition(item.floor_number, item.room_code);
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
  // FIXED-ORBIT THREE.JS GEDUNG 2 + SLICE & OVERHEAD 2D SCHEME PREVIEW
  // =========================================================================

  var threeEngine = (function () {
    var renderer = null;
    var scene = null;
    var camera = null;
    var controls = null;
    var raycaster = null;
    var pointer = null;
    var paused = false;
    var fallbackMode = false;
    var pickMeshes = [];
    var floorGroups = [];
    var bldgRootGroup = null;
    var hoverFloorGroup = null;
    var cutFloorNum = null;
    var floorOverlayMesh = null;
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
          enterFloorWithTransition(state.floorNumber, '');
        });
      });
    }

    function createInvertedLShape(inset) {
      var THREE = window.THREE;
      var pad = inset || 0;
      var minX = -11 + pad;
      var maxX = 11 - pad;
      var notchX = -2.38 + pad;
      var minZ = -14 + pad;
      var midZ = 0.0 - pad;
      var maxZ = 14 - pad;

      var s = new THREE.Shape();
      s.moveTo(minX, -minZ);
      s.lineTo(maxX, -minZ);
      s.lineTo(maxX, -maxZ);
      s.lineTo(notchX, -maxZ);
      s.lineTo(notchX, -midZ);
      s.lineTo(minX, -midZ);
      s.closePath();
      return s;
    }

    function paint2dSchemeTexture(floorData) {
      var canvas = document.createElement('canvas');
      canvas.width = 512;
      canvas.height = 640;
      var ctx = canvas.getContext('2d');
      var sx = 512 / 1000;
      var sy = 640 / 1240;

      ctx.fillStyle = '#f8fafc';
      ctx.fillRect(0, 0, 512, 640);

      var rooms = floorData ? (floorData.rooms || []) : [];
      rooms.forEach(function (rm) {
        var g = rm.geometry || {};
        ctx.fillStyle = rm.category === 'classroom' ? '#dbeafe' :
                        rm.category === 'auditorium' ? '#e0e7ff' :
                        rm.category === 'stage' ? '#fef3c7' :
                        rm.category === 'laboratory' || rm.category === 'library' || rm.category === 'prayer_room' ? '#d1fae5' :
                        '#e2e8f0';
        ctx.fillRect(g.x * sx, g.y * sy, g.w * sx, g.h * sy);
        ctx.strokeStyle = '#334155';
        ctx.lineWidth = 2;
        ctx.strokeRect(g.x * sx, g.y * sy, g.w * sx, g.h * sy);
      });

      var tex = new window.THREE.CanvasTexture(canvas);
      tex.needsUpdate = true;
      return tex;
    }

    function makeFacadeTexture(baseHex, accentHex, gridRows, gridCols) {
      var canvas = document.createElement('canvas');
      canvas.width = 512;
      canvas.height = 1024;
      var ctx = canvas.getContext('2d');
      var w = 512, h = 1024;

      // Base concrete/plaster fill
      ctx.fillStyle = baseHex;
      ctx.fillRect(0, 0, w, h);

      // Subtle noise grain for concrete texture
      var imgData = ctx.getImageData(0, 0, w, h);
      var d = imgData.data;
      for (var i = 0; i < d.length; i += 4) {
        var n = (Math.random() - 0.5) * 18;
        d[i] = Math.max(0, Math.min(255, d[i] + n));
        d[i+1] = Math.max(0, Math.min(255, d[i+1] + n));
        d[i+2] = Math.max(0, Math.min(255, d[i+2] + n));
      }
      ctx.putImageData(imgData, 0, 0);

      // Window grid
      var cellW = w / gridCols;
      var cellH = h / gridRows;
      var padX = cellW * 0.18;
      var padY = cellH * 0.22;
      ctx.fillStyle = accentHex;
      for (var r = 0; r < gridRows; r++) {
        for (var c = 0; c < gridCols; c++) {
          var wx = c * cellW + padX;
          var wy = r * cellH + padY;
          var ww = cellW - padX * 2;
          var wh = cellH - padY * 2;
          ctx.fillRect(wx, wy, ww, wh);
          // Window frame highlight
          ctx.strokeStyle = 'rgba(255,255,255,0.18)';
          ctx.lineWidth = 1.5;
          ctx.strokeRect(wx, wy, ww, wh);
          // Glass reflection diagonal
          ctx.strokeStyle = 'rgba(255,255,255,0.09)';
          ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(wx + 2, wy + 2); ctx.lineTo(wx + ww * 0.4, wy + 2); ctx.stroke();
        }
      }

      // Horizontal floor divider lines
      ctx.strokeStyle = 'rgba(0,0,0,0.22)';
      ctx.lineWidth = 2;
      for (var row = 1; row < gridRows; row++) {
        ctx.beginPath();
        ctx.moveTo(0, row * cellH);
        ctx.lineTo(w, row * cellH);
        ctx.stroke();
      }

      var tex = new window.THREE.CanvasTexture(canvas);
      tex.wrapS = tex.wrapT = window.THREE.RepeatWrapping;
      tex.needsUpdate = true;
      return tex;
    }

    function makeConcreteGroundTexture() {
      var canvas = document.createElement('canvas');
      canvas.width = 512; canvas.height = 512;
      var ctx = canvas.getContext('2d');
      ctx.fillStyle = '#d8d4cd';
      ctx.fillRect(0, 0, 512, 512);
      // Grid lines for concrete slabs
      ctx.strokeStyle = 'rgba(0,0,0,0.12)';
      ctx.lineWidth = 1.5;
      for (var i = 0; i <= 512; i += 64) {
        ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, 512); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(512, i); ctx.stroke();
      }
      // Noise
      var imgData = ctx.getImageData(0, 0, 512, 512);
      var d = imgData.data;
      for (var j = 0; j < d.length; j += 4) {
        var nv = (Math.random() - 0.5) * 14;
        d[j] = Math.max(0, Math.min(255, d[j] + nv));
        d[j+1] = Math.max(0, Math.min(255, d[j+1] + nv));
        d[j+2] = Math.max(0, Math.min(255, d[j+2] + nv));
      }
      ctx.putImageData(imgData, 0, 0);
      var tex = new window.THREE.CanvasTexture(canvas);
      tex.wrapS = tex.wrapT = window.THREE.RepeatWrapping;
      tex.repeat.set(6, 6);
      tex.needsUpdate = true;
      return tex;
    }

    function buildGunadarmaGedung2(bInfo) {
      var THREE = window.THREE;
      bldgRootGroup = new THREE.Group();
      scene.add(bldgRootGroup);

      // === PRE-BAKE CANVAS TEXTURES ===
      var texLime  = makeFacadeTexture('#c8e278', '#1a2e0a', 4, 3);
      var texPeach = makeFacadeTexture('#e8955a', '#3a1500', 4, 3);
      var texLobby = makeFacadeTexture('#1a3550', '#0d2240', 3, 4);
      texLime.repeat.set(1, 1);
      texPeach.repeat.set(1, 1);
      texLobby.repeat.set(1, 1);

      // === MATERIALS — PBR + canvas texture ===
      var matPurple   = new THREE.MeshStandardMaterial({ color: 0x4a2070, roughness: 0.45, metalness: 0.22 });
      var matLimeWall = new THREE.MeshStandardMaterial({ color: 0xd0e88a, map: texLime,  roughness: 0.78, metalness: 0.02 });
      var matPeachWall= new THREE.MeshStandardMaterial({ color: 0xeea070, map: texPeach, roughness: 0.76, metalness: 0.02 });
      var matLedge    = new THREE.MeshStandardMaterial({ color: 0xe0e6f0, roughness: 0.50, metalness: 0.10 });
      var matGlassDark= new THREE.MeshStandardMaterial({ color: 0x1a3550, roughness: 0.08, metalness: 0.72, transparent: true, opacity: 0.92 });
      var matGlassBlue= new THREE.MeshStandardMaterial({ color: 0x3dafc8, roughness: 0.08, metalness: 0.55, transparent: true, opacity: 0.72 });
      var matPodium   = new THREE.MeshStandardMaterial({ color: 0x3a4455, roughness: 0.82, metalness: 0.05 });
      var matLobbyWall= new THREE.MeshStandardMaterial({ color: 0x1e3f5c, map: texLobby, roughness: 0.12, metalness: 0.65, transparent: true, opacity: 0.90 });
      var matConcrete = new THREE.MeshStandardMaterial({ color: 0xd8d4cd, map: makeConcreteGroundTexture(), roughness: 0.90, metalness: 0.02 });
      var matAC       = new THREE.MeshStandardMaterial({ color: 0xd0d8e8, roughness: 0.42, metalness: 0.35 });

      var floorH = 2.45;
      var slabShape = createInvertedLShape(0);
      var extGeo = new THREE.ExtrudeGeometry(slabShape, {
        depth: floorH - 0.12,
        bevelEnabled: false,
        steps: 1
      });
      extGeo.rotateX(-Math.PI / 2);

      var floors = bInfo.floors || [];
      var totalH = floors.length * (floorH + 0.08) + 0.5;

      // === GROUND — beton/concrete pad (no road, no trees) ===
      var ground = new THREE.Mesh(new THREE.PlaneGeometry(70, 60), matConcrete);
      ground.rotation.x = -Math.PI / 2;
      ground.position.set(0, -0.02, 0);
      ground.receiveShadow = true;
      bldgRootGroup.add(ground);

      // === PLINTH / PODIUM BETON ===
      var plinthGeo = new THREE.ExtrudeGeometry(createInvertedLShape(-0.5), { depth: 0.55, bevelEnabled: false });
      plinthGeo.rotateX(-Math.PI / 2);
      var plinth = new THREE.Mesh(plinthGeo, matPodium);
      plinth.position.y = 0.0;
      plinth.receiveShadow = true;
      plinth.castShadow = true;
      bldgRootGroup.add(plinth);

      // Raised entrance platform (selatan)
      var entrancePad = new THREE.Mesh(
        new THREE.BoxGeometry(13.5, 0.22, 3.0),
        matPodium
      );
      entrancePad.position.set(4.5, 0.11, 15.5);
      entrancePad.receiveShadow = true;
      bldgRootGroup.add(entrancePad);

      // === KOLOM VERTIKAL UNGU (structural columns) ===
      var pillarCoords = [
        [11.05, -14.05], [11.05, -7.0], [11.05, 0.0], [11.05, 7.0], [11.05, 14.05],
        [-2.38, 14.05], [4.5, 14.05],
        [-2.38, 7.0], [-2.38, 0.0],
        [-11.05, 0.0], [-11.05, -7.0], [-11.05, -14.05],
        [-3.5, -14.05], [4.2, -14.05]
      ];
      pillarCoords.forEach(function (pt) {
        var col = new THREE.Mesh(new THREE.BoxGeometry(0.92, totalH + 0.5, 0.92), matPurple);
        col.position.set(pt[0], totalH / 2 + 0.5, pt[1]);
        col.castShadow = true;
        col.receiveShadow = true;
        col.userData.isSpineCol = true;
        bldgRootGroup.add(col);
      });

      // === HORIZONTAL BELT / SPANDREL BAND tiap 3 lantai ===
      [3, 6, 9, 12].forEach(function(beltFloor) {
        var by = 0.55 + (beltFloor - 1) * (floorH + 0.08) + floorH;
        var bE = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.50, 28.2), matPurple);
        bE.position.set(11.15, by, 0);
        bldgRootGroup.add(bE);
        var bS = new THREE.Mesh(new THREE.BoxGeometry(13.6, 0.50, 0.32), matPurple);
        bS.position.set(4.5, by, 14.15);
        bldgRootGroup.add(bS);
        var bN = new THREE.Mesh(new THREE.BoxGeometry(22.3, 0.50, 0.32), matPurple);
        bN.position.set(0, by, -14.15);
        bldgRootGroup.add(bN);
        // West inner notch belt
        var bW = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.50, 14.1), matPurple);
        bW.position.set(-2.43, by, 7.0);
        bldgRootGroup.add(bW);
      });

      // === CURTAIN GLASS (Tangga Barat + Koridor Utara) ===
      var southStairGlass = new THREE.Mesh(new THREE.BoxGeometry(5.4, totalH - 0.6, 0.32), matGlassBlue);
      southStairGlass.position.set(-6.8, totalH / 2 + 0.4, 0.08);
      southStairGlass.castShadow = false;
      southStairGlass.userData.isSpineCol = true;
      bldgRootGroup.add(southStairGlass);

      var northCorridorGlass = new THREE.Mesh(new THREE.BoxGeometry(2.4, totalH - 0.6, 0.32), matGlassBlue);
      northCorridorGlass.position.set(-5.3, totalH / 2 + 0.4, -14.15);
      northCorridorGlass.userData.isSpineCol = true;
      bldgRootGroup.add(northCorridorGlass);

      // === PARAPET ATAP ===
      var parapetGeo = new THREE.ExtrudeGeometry(createInvertedLShape(-0.3), { depth: 0.65, bevelEnabled: false });
      parapetGeo.rotateX(-Math.PI / 2);
      var parapet = new THREE.Mesh(parapetGeo, matPurple);
      parapet.position.y = totalH + 0.5;
      parapet.castShadow = true;
      bldgRootGroup.add(parapet);

      // === ROOFTOP EQUIPMENT (AC units, water tank) ===
      var roofY = totalH + 1.1;
      // AC outdoor units on roof parapet
      [[-8, -10], [-5, -10], [-2, -10], [2, -10], [5, -10], [8, -10],
       [-8, 10], [-4, 10], [0, 10], [4, 10], [8, 10]].forEach(function(pos) {
        var ac = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.8, 0.9), matAC);
        ac.position.set(pos[0], roofY, pos[1]);
        ac.castShadow = true;
        bldgRootGroup.add(ac);
        // AC fan grille detail
        var grille = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.5, 0.12),
          new THREE.MeshStandardMaterial({ color: 0xb0b8cc, roughness: 0.5, metalness: 0.4 }));
        grille.position.set(pos[0], roofY - 0.1, pos[1] + 0.5);
        bldgRootGroup.add(grille);
      });
      // Water tower / rooftop box
      var tank = new THREE.Mesh(new THREE.BoxGeometry(3.5, 2.8, 2.8), matPodium);
      tank.position.set(7, roofY + 1.4, -5);
      tank.castShadow = true;
      bldgRootGroup.add(tank);
      // Stair penthouse
      var pent = new THREE.Mesh(new THREE.BoxGeometry(4.0, 2.0, 3.5), matPurple);
      pent.position.set(-8, roofY + 1.0, -10);
      pent.castShadow = true;
      bldgRootGroup.add(pent);

      var edgeGeo = new THREE.EdgesGeometry(extGeo);

      floors.forEach(function (fl, idx) {
        var fNum = parseInt(fl.floor_number, 10);
        var fg = new THREE.Group();
        var baseY = 0.55 + idx * (floorH + 0.08);
        fg.position.y = baseY;

        // Choose material with canvas texture
        var bodyMat;
        if (fNum <= 2) {
          bodyMat = matLobbyWall.clone();
        } else if (fNum >= 10) {
          bodyMat = matPeachWall.clone();
        } else {
          bodyMat = matLimeWall.clone();
        }

        var shell = new THREE.Mesh(extGeo, bodyMat);
        shell.castShadow = true;
        shell.receiveShadow = true;
        // Crisp slab edge outline
        shell.add(new THREE.LineSegments(edgeGeo,
          new THREE.LineBasicMaterial({ color: 0x2a1038, transparent: true, opacity: 0.22 })));
        fg.add(shell);

        // === WINDOW RECESSES + SUNSHADE LEDGES (lantai 3-11) ===
        if (fNum >= 3 && fNum <= 11) {
          var isBrFloor = (fNum === 3 || fNum === 6);

          // Window helper: adds recessed dark glass + projecting ledge
          function addWindow(x, y, z, wW, wH, wD, side) {
            // Dark glass pane (inset)
            var pane = new THREE.Mesh(new THREE.BoxGeometry(wW, wH, wD), matGlassDark.clone());
            pane.position.set(x, y, z);
            fg.add(pane);
            // Sunshade / ledge above (purple, projects outward)
            var lW = side === 'EW' ? wW + 0.6 : wW;
            var lD = side === 'NS' ? wD + 0.5 : wD;
            var shade = new THREE.Mesh(new THREE.BoxGeometry(
              side === 'EW' ? lW : wW + 0.3,
              0.20,
              side === 'NS' ? lD : wD + 0.3
            ), matLedge);
            shade.position.set(x + (side === 'E' ? 0.28 : side === 'W' ? -0.28 : 0),
                               y + wH * 0.56,
                               z + (side === 'S' ? 0.28 : side === 'N' ? -0.28 : 0));
            fg.add(shade);
            // Purple window frame border (subtle depth)
            var frame = new THREE.Mesh(new THREE.BoxGeometry(
              side === 'EW' ? wW + 0.26 : wW + 0.14,
              wH + 0.14,
              side === 'NS' ? wD + 0.26 : wD + 0.14
            ), matPurple);
            frame.position.set(x, y, z);
            fg.add(frame);
            // Re-add glass on top of frame
            var pane2 = new THREE.Mesh(new THREE.BoxGeometry(wW, wH, wD), matGlassDark.clone());
            pane2.position.set(x + (side === 'E' ? 0.04 : side === 'W' ? -0.04 : 0),
                               y,
                               z + (side === 'S' ? 0.04 : side === 'N' ? -0.04 : 0));
            fg.add(pane2);
          }

          // East face windows
          var eastZ = isBrFloor ? [-10.5, -5.8, 4.2, 10.2] : [-10.5, -3.5, 3.5, 10.5];
          eastZ.forEach(function(wz) {
            addWindow(11.06, floorH * 0.42, wz, 0.14, 1.5, 3.8, 'E');
            // AC unit on each floor, east side
            if (fNum >= 4 && fNum <= 11) {
              var ac = new THREE.Mesh(new THREE.BoxGeometry(0.6, 0.5, 0.5), matAC);
              ac.position.set(11.4, floorH * 0.15, wz + 2.2);
              fg.add(ac);
            }
          });

          // South face windows
          [0.8, 7.6].forEach(function(wx) {
            addWindow(wx, floorH * 0.42, 14.06, 4.0, 1.5, 0.14, 'S');
          });

          // West inner face windows
          [3.5, 10.0].forEach(function(wz) {
            addWindow(-2.44, floorH * 0.42, wz, 0.14, 1.5, 3.8, 'W');
          });

          // North face windows
          [0.8, 7.4].forEach(function(wx) {
            addWindow(wx, floorH * 0.42, -14.06, 3.8, 1.5, 0.14, 'N');
          });

          // Horizontal concrete spandrel strip under windows
          var spandrelE = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.38, 28.3), matPodium);
          spandrelE.position.set(11.12, floorH * 0.07, 0);
          fg.add(spandrelE);
        }

        // === JEMBATAN Lantai 3 & 6 ===
        if (fNum === 3 || fNum === 6) {
          var bDeck = new THREE.Mesh(new THREE.BoxGeometry(7.4, 0.42, 4.8), matLimeWall);
          bDeck.position.set(14.7, 0.21, -1.5);
          var bSide1 = new THREE.Mesh(new THREE.BoxGeometry(7.3, 1.6, 0.24), matGlassBlue);
          bSide1.position.set(14.7, 1.0, 0.8);
          var bSide2 = new THREE.Mesh(new THREE.BoxGeometry(7.3, 1.6, 0.24), matGlassBlue);
          bSide2.position.set(14.7, 1.0, -3.8);
          var bRoof = new THREE.Mesh(new THREE.BoxGeometry(7.6, 0.38, 5.2), matPurple);
          bRoof.position.set(14.7, 2.1, -1.5);
          var bGroup = new THREE.Group();
          bGroup.add(bDeck, bSide1, bSide2, bRoof);
          fg.add(bGroup);
        }

        // === ROOFTOP DETAILS Lantai 12 ===
        if (fNum === 12) {
          var roofCapGeo = new THREE.ExtrudeGeometry(createInvertedLShape(-0.4), { depth: 1.0, bevelEnabled: false });
          roofCapGeo.rotateX(-Math.PI / 2);
          var roofCap = new THREE.Mesh(roofCapGeo, matPurple);
          roofCap.position.y = floorH + 0.1;
          roofCap.castShadow = true;
          fg.add(roofCap);
          // Wide overhanging cornice
          var cGeo = new THREE.ExtrudeGeometry(createInvertedLShape(-1.0), { depth: 0.38, bevelEnabled: false });
          cGeo.rotateX(-Math.PI / 2);
          var cornice = new THREE.Mesh(cGeo, matLedge);
          cornice.position.y = floorH + 1.15;
          fg.add(cornice);
        }

        fg.userData = {
          buildingCode: 'K2',
          floorNumber: fNum,
          baseY: baseY,
          idx: idx,
          shellMesh: shell,
          originalColor: bodyMat.color.getHex()
        };
        shell.userData.floorGroup = fg;

        bldgRootGroup.add(fg);
        floorGroups.push(fg);
        pickMeshes.push(shell);
      });

      // Reusable top-down 2D preview plane shown on top of clicked floor slab during fly-over
      floorOverlayMesh = new THREE.Mesh(
        new THREE.PlaneGeometry(21.6, 27.6),
        new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.96 })
      );
      floorOverlayMesh.rotation.x = -Math.PI / 2;
      floorOverlayMesh.visible = false;
      scene.add(floorOverlayMesh);

      // Single crisp label tag on top of building
      if (labelsLayer) {
        labelEl = document.createElement('button');
        labelEl.type = 'button';
        labelEl.className = 'map-3d-tag';
        labelEl.innerHTML = '<strong>Gedung 2 Kampus K</strong><span>12 Lantai</span>';
        labelEl.addEventListener('click', function () {
          enterFloorWithTransition(state.floorNumber, '');
        });
        labelsLayer.appendChild(labelEl);
      }
    }

    function updateLabelPosition() {
      if (!camera || !canvas3d || !labelEl || !labelsLayer) return;
      var w = canvas3d.clientWidth;
      var h = canvas3d.clientHeight;
      if (!w || !h) return;
      labelsLayer.hidden = (state.view !== 'building' || cutFloorNum !== null);
      if (labelsLayer.hidden) return;

      var pos = new window.THREE.Vector3(0, 12 * 2.55 + 4.2, 0);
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
        var isVisibleFloor = (cutFloorNum === null || ud.floorNumber <= cutFloorNum);
        fg.visible = isVisibleFloor;

        var isSelected = (ud.floorNumber === state.floorNumber);
        var isHovered = (hoverFloorGroup === fg);

        if (cutFloorNum === ud.floorNumber) {
          shell.material.color.setHex(0xffffff);
        } else if (isSelected) {
          shell.material.color.setHex(0xfacc15);
        } else if (isHovered) {
          shell.material.color.setHex(0x93c5fd);
        } else {
          shell.material.color.setHex(ud.originalColor);
        }
      });
    }

    function syncCameraToFixedPOV(instant) {
      if (fallbackMode || !camera || !controls || !window.THREE) return;
      var THREE = window.THREE;
      var portraitScale = (camera.aspect && camera.aspect < 1.05) ? Math.min(1.8, 1.28 / Math.max(0.55, camera.aspect)) : 1.0;

      // Exact Ideal Fixed Architectural Hero POV showing whole Gedung 2 centered!
      var midY = state.exploded ? 23 : 14.5;
      targetCamPos = new THREE.Vector3(-34 * portraitScale, (midY + 18) * portraitScale, 54 * portraitScale);
      targetLookAt = new THREE.Vector3(0, midY, 0);

      if (instant || prefersReducedMotion()) {
        camera.position.copy(targetCamPos);
        controls.target.copy(targetLookAt);
        targetCamPos = null;
        targetLookAt = null;
      }
      refreshSlabHighlights();
    }

    function flyOverheadToFloor(flNum, flData) {
      if (fallbackMode || !camera || !controls || !window.THREE) return;
      var THREE = window.THREE;
      cutFloorNum = flNum;
      var targetY = 0.45 + (flNum - 1) * (2.45 + 0.08) + 2.4;

      if (floorOverlayMesh) {
        if (floorOverlayMesh.material.map) floorOverlayMesh.material.map.dispose();
        floorOverlayMesh.material.map = paint2dSchemeTexture(flData);
        floorOverlayMesh.material.needsUpdate = true;
        floorOverlayMesh.position.set(0, targetY, 0);
        floorOverlayMesh.visible = true;
      }

      if (bldgRootGroup) {
        bldgRootGroup.children.forEach(function (ch) {
          if (ch.userData && ch.userData.isSpineCol) ch.visible = false;
        });
      }

      refreshSlabHighlights();

      // Smooth overhead fly to top-down view above target floor
      targetCamPos = new THREE.Vector3(0, targetY + 34, 4);
      targetLookAt = new THREE.Vector3(0, targetY, 0);
    }

    function clearFloorCut() {
      cutFloorNum = null;
      if (floorOverlayMesh) floorOverlayMesh.visible = false;
      if (bldgRootGroup) {
        bldgRootGroup.children.forEach(function (ch) {
          if (ch.userData && ch.userData.isSpineCol) ch.visible = !(state.exploded);
        });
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
      window.requestAnimationFrame(animate);

      if (targetCamPos && targetLookAt) {
        camera.position.lerp(targetCamPos, 0.14);
        controls.target.lerp(targetLookAt, 0.14);
        if (camera.position.distanceTo(targetCamPos) < 0.18) {
          targetCamPos = null;
          targetLookAt = null;
        }
      }

      var gapAdd = (state.exploded && cutFloorNum === null) ? 1.85 : 0;
      floorGroups.forEach(function (fg) {
        var ud = fg.userData;
        var goalY = ud.baseY + ud.idx * gapAdd;
        if (prefersReducedMotion()) {
          fg.position.y = goalY;
        } else {
          fg.position.y += (goalY - fg.position.y) * 0.16;
        }
      });

      if (bldgRootGroup && cutFloorNum === null) {
        bldgRootGroup.children.forEach(function (ch) {
          if (ch.userData && ch.userData.isSpineCol) {
            ch.visible = !state.exploded;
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
      scene.background = new THREE.Color(0xf2f0ee);
      // No fog — isolated building look

      camera = new THREE.PerspectiveCamera(42, 1.6, 0.5, 320);

      // Fixed-distance Drag & Rotate ONLY (no pan, no zoom away from fixed POV!)
      if (THREE.OrbitControls) {
        controls = new THREE.OrbitControls(camera, canvas3d);
        controls.enableDamping = !prefersReducedMotion();
        controls.dampingFactor = 0.08;
        controls.enablePan = false;
        controls.enableZoom = false;
        controls.enableRotate = true;
        controls.maxPolarAngle = Math.PI * 0.47;
        controls.minPolarAngle = 0.12;
        controls.target.set(0, 14.5, 0);
      }

      // Hemisphere sky + warm ground bounce
      scene.add(new THREE.HemisphereLight(0xfff8f0, 0x887766, 1.4));

      // Sun — SE angle, strong to give depth to window recesses
      var sun = new THREE.DirectionalLight(0xfff3cc, 1.65);
      sun.position.set(42, 72, 44);
      sun.castShadow = true;
      sun.shadow.mapSize.width = 2048;
      sun.shadow.mapSize.height = 2048;
      sun.shadow.camera.near = 5;
      sun.shadow.camera.far = 180;
      sun.shadow.camera.left = -50;
      sun.shadow.camera.right = 50;
      sun.shadow.camera.top = 55;
      sun.shadow.camera.bottom = -50;
      sun.shadow.bias = -0.001;
      scene.add(sun);

      // Fill from west (glass stair side)
      var fill = new THREE.DirectionalLight(0xaad4ff, 0.48);
      fill.position.set(-38, 28, -20);
      scene.add(fill);

      // Warm ambient bounce from ground
      scene.add(new THREE.AmbientLight(0xfff4e8, 0.28));

      var b2 = getBuilding('K2');
      if (b2) buildGunadarmaGedung2(b2);

      raycaster = new THREE.Raycaster();
      pointer = new THREE.Vector2();

      canvas3d.addEventListener('pointerdown', function (ev) {
        pointerDownXY = { x: ev.clientX, y: ev.clientY };
      });

      canvas3d.addEventListener('pointermove', function (ev) {
        if (cutFloorNum !== null) return;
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
            hover3dTip.textContent = 'Gedung 2 — Lantai ' + ud.floorNumber + ' (Klik untuk buka Denah 2D)';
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
        if (hover3dTip) hover3dTip.hidden = true;
        enterFloorWithTransition(hoverFloorGroup.userData.floorNumber, '');
      });

      window.addEventListener('resize', handleResize);
      if (window.ResizeObserver && canvas3d.parentElement) {
        new window.ResizeObserver(handleResize).observe(canvas3d.parentElement);
      }

      handleResize();
      syncCameraToFixedPOV(true);
      refreshSlabHighlights();
      animate();
    }

    return {
      init: init,
      isFallback: function () { return fallbackMode; },
      syncCameraToFixedPOV: syncCameraToFixedPOV,
      flyOverheadToFloor: flyOverheadToFloor,
      clearFloorCut: clearFloorCut,
      refreshSlabHighlights: refreshSlabHighlights,
      setPaused: function (val) {
        var wasPaused = paused;
        paused = val;
        if (wasPaused && !paused && !fallbackMode) {
          handleResize();
          animate();
        }
      }
    };
  })();

  // =========================================================================
  // EVENT WIRING
  // =========================================================================

  modeTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-mode-tab');
      if (target === 'floor') {
        enterFloorWithTransition(state.floorNumber, '');
      } else {
        setView('building', false);
      }
    });
  });

  if (crumbBuilding) {
    crumbBuilding.addEventListener('click', function () {
      setView('building', false);
    });
  }

  bldgBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      setView('building', false);
    });
  });

  if (explodeBtn) {
    explodeBtn.addEventListener('click', function () {
      state.exploded = !state.exploded;
      explodeBtn.setAttribute('aria-pressed', state.exploded ? 'true' : 'false');
      explodeBtn.classList.toggle('is-active', state.exploded);
      threeEngine.syncCameraToFixedPOV(false);
    });
  }

  if (enter2dBtn) {
    enter2dBtn.addEventListener('click', function () {
      enterFloorWithTransition(state.floorNumber, '');
    });
  }

  var btn3dReset = document.getElementById('map-3d-reset');
  if (btn3dReset) btn3dReset.addEventListener('click', function () { threeEngine.syncCameraToFixedPOV(false); });

  var btn2dIn = document.getElementById('map-2d-zoom-in');
  var btn2dOut = document.getElementById('map-2d-zoom-out');
  var btn2dReset = document.getElementById('map-2d-reset');
  var btn2dBack3d = document.getElementById('map-2d-back-3d');
  if (btn2dIn) btn2dIn.addEventListener('click', function () { adjust2dZoom(1.22); });
  if (btn2dOut) btn2dOut.addEventListener('click', function () { adjust2dZoom(0.82); });
  if (btn2dReset) btn2dReset.addEventListener('click', resetPanZoom);
  if (btn2dBack3d) btn2dBack3d.addEventListener('click', function () { setView('building', false); });

  if (infoClose) {
    infoClose.addEventListener('click', clearRoomSelection);
  }

  threeEngine.init();
  setView(state.view, true);
})();

<?php
$overviewJson = json_encode($overview, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
$initialFloorJson = json_encode($initialFloor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
?>

<section
  class="campus-map-shell"
  id="campus-map-app"
  data-api-url="<?= e(url('/api/map.php')) ?>"
  data-browse-url="<?= e(url('/browse.php')) ?>"
  data-initial-building="K2"
  data-initial-floor="<?= (int)($initialFloorNumber ?? 3) ?>"
  data-initial-room="<?= e($initialRoomCode ?? '') ?>"
  data-initial-view="<?= e($initialView ?? 'campus') ?>"
  aria-label="Peta Kampus 3D dan Denah Lantai Interaktif Gedung 2 Universitas Gunadarma Kampus K"
>
  <script type="application/json" id="campus-map-overview-data"><?= $overviewJson ?: '{}' ?></script>
  <script type="application/json" id="campus-map-initial-floor-data"><?= $initialFloorJson ?: '{}' ?></script>

  <!-- Compact Architectural Map Topbar -->
  <header class="map-topbar">
    <div class="map-topbar-left">
      <nav class="map-breadcrumb" aria-label="Breadcrumb peta kampus">
        <button type="button" class="map-crumb-btn" data-map-nav="campus">Kampus K Karawaci</button>
        <span class="map-crumb-sep" aria-hidden="true">/</span>
        <button type="button" class="map-crumb-btn" data-map-nav="building" id="map-crumb-building" hidden>Gedung 2</button>
        <span class="map-crumb-sep" id="map-crumb-sep-floor" hidden aria-hidden="true">/</span>
        <span class="map-crumb-current" id="map-crumb-floor" hidden>Lantai 3</span>
      </nav>
      <div class="map-location-sub">
        <span class="font-mono">Gedung 2 Universitas Gunadarma • Jl. Kelapa Dua Raya No. 93</span>
      </div>
    </div>

    <div class="map-topbar-center" role="tablist" aria-label="Mode visualisasi peta kampus">
      <button type="button" class="map-mode-tab is-active" role="tab" aria-selected="true" data-mode-tab="campus">
        <span>3D Kampus</span>
      </button>
      <button type="button" class="map-mode-tab" role="tab" aria-selected="false" data-mode-tab="building">
        <span>3D Gedung</span>
      </button>
      <button type="button" class="map-mode-tab" role="tab" aria-selected="false" data-mode-tab="floor">
        <span>Denah 2D</span>
      </button>
    </div>

    <div class="map-topbar-right">
      <div class="map-search-wrap">
        <label for="map-room-search" class="visually-hidden">Cari ruangan atau fasilitas gedung 2</label>
        <span class="map-search-icon" aria-hidden="true">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </span>
        <input
          type="search"
          id="map-room-search"
          class="form-control-modern map-search-input"
          placeholder="Cari ruang (Auditorium, Panggung, Sekdos, Perpus, Praktikum, K2-401)..."
          autocomplete="off"
        >
        <div class="map-search-results" id="map-search-results" hidden role="listbox" aria-label="Hasil pencarian ruangan"></div>
      </div>
    </div>
  </header>

  <!-- Main Workspace Canvas -->
  <div class="map-stage-workspace">
    <!-- Floating Building & Floor Dock -->
    <aside class="map-contextual-left" aria-label="Pemilih lantai Gedung 2">
      <div class="map-dock-card">
        <div class="map-dock-heading">Fokus Bangunan Aktif</div>
        <div class="map-building-pills" role="group" aria-label="Gedung Kampus K">
          <button type="button" class="map-bldg-btn is-active" data-select-building="K2">
            <span class="map-bldg-code">G2</span>
            <span class="map-bldg-meta">
              <strong>Gedung 2 Kampus K</strong>
              <small>12 Lantai • Denah L-Terbalik</small>
            </span>
          </button>
        </div>

        <div class="map-floor-section" id="map-floor-dock" hidden>
          <div class="map-floor-dock-head">
            <span class="map-dock-heading mb-0" id="map-floor-dock-title">Lantai 1 – 12</span>
            <button type="button" class="map-mini-btn" id="map-explode-btn" aria-pressed="false" title="Pisahkan lantai secara vertikal di 3D">
              Terurai
            </button>
          </div>
          <div class="map-floor-list" id="map-floor-list" role="listbox" aria-label="Daftar lantai Gedung 2"></div>
          <div class="map-dock-actions">
            <button type="button" class="btn-tt btn-tt-primary btn-tt-sm w-100" id="map-enter-2d-btn">
              Buka Denah Lantai 3 &rarr;
            </button>
            <button type="button" class="btn-tt btn-tt-secondary btn-tt-sm w-100" data-map-nav="campus">
              &larr; Kembali ke 3D Kampus
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Level A & B: 3D WebGL Viewport (+ WebGL Fallback) -->
    <div class="map-canvas-panel" id="map-3d-panel">
      <canvas id="campus-webgl-canvas" aria-label="Visualisasi 3D Gedung 2 Universitas Gunadarma Kampus K"></canvas>
      <div id="map-3d-labels-layer" class="map-3d-labels" aria-hidden="true"></div>

      <!-- Subtle Compass Indicator on 3D Canvas -->
      <div class="map-3d-compass" aria-hidden="true" title="Arah Mata Angin (Utara menghadap ke area lift/toilet)">
        <svg width="46" height="46" viewBox="0 0 64 64">
          <circle cx="32" cy="32" r="28" fill="rgba(255,255,255,0.92)" stroke="#cbd5e1" stroke-width="2" />
          <polygon points="32,8 37,30 32,26 27,30" fill="#1d4ed8" />
          <polygon points="32,56 37,34 32,38 27,34" fill="#94a3b8" />
          <text x="32" y="18" text-anchor="middle" class="map-compass-n">U</text>
          <text x="12" y="36" text-anchor="middle" class="map-compass-dir">B</text>
          <text x="52" y="36" text-anchor="middle" class="map-compass-dir">T</text>
          <text x="32" y="54" text-anchor="middle" class="map-compass-dir">S</text>
        </svg>
      </div>

      <!-- Fallback 2D Isometric Architectural Diagram when WebGL is unavailable -->
      <div id="map-webgl-fallback" class="map-webgl-fallback" hidden>
        <div class="map-fallback-notice">
          <span class="status-chip chip-published font-mono">Diagram Arsitektural Gedung 2</span>
          <p class="small tt-muted mb-0 mt-1">Klik Gedung 2 di bawah ini untuk memilih lantai dan membuka denah 2D interaktif.</p>
        </div>
        <svg viewBox="0 0 800 460" class="map-iso-svg" role="img" aria-label="Diagram isometrik Gedung 2 Kampus K berbentuk L-terbalik">
          <defs>
            <linearGradient id="isoGround2" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#e5edf7" />
              <stop offset="100%" stop-color="#d2dfef" />
            </linearGradient>
          </defs>
          <rect width="800" height="460" fill="url(#isoGround2)" rx="16" />
          <path d="M90 365 L710 365 L745 415 L55 415 Z" fill="#cbd5e1" stroke="#94a3b8" stroke-width="1.5" />
          <g class="map-iso-building" data-iso-building="K2" tabindex="0" role="button" aria-label="Pilih Gedung 2 (12 Lantai)">
            <!-- Tower main Lime-Sage + Terracotta top + Purple mullions + Blue Glass stair shaft -->
            <polygon points="310,120 420,85 420,340 310,375" fill="#cbe5a8" stroke="#5a2f6e" stroke-width="3" />
            <polygon points="420,85 520,130 520,385 420,340" fill="#a8cb80" stroke="#5a2f6e" stroke-width="3" />
            <polygon points="310,120 420,85 420,160 310,195" fill="#e8a878" stroke="#5a2f6e" stroke-width="2" />
            <polygon points="420,85 520,130 520,205 420,160" fill="#d9905c" stroke="#5a2f6e" stroke-width="2" />
            <polygon points="275,130 310,120 310,375 275,385" fill="#3b82c4" stroke="#5a2f6e" stroke-width="2.5" />
            <text x="405" y="62" text-anchor="middle" class="map-iso-title">Gedung 2 Kampus K (12 Lantai)</text>
          </g>
        </svg>
      </div>

      <!-- Hover Tooltip for 3D Campus & Building -->
      <div class="map-hover-pill" id="map-3d-hover-tooltip" hidden></div>

      <!-- Canvas Controls Bottom-Left -->
      <div class="map-canvas-controls" role="group" aria-label="Kontrol kamera 3D">
        <button type="button" class="map-ctrl-btn" id="map-3d-zoom-in" title="Perbesar kamera 3D" aria-label="Perbesar kamera 3D">+</button>
        <button type="button" class="map-ctrl-btn" id="map-3d-zoom-out" title="Perkecil kamera 3D" aria-label="Perkecil kamera 3D">&minus;</button>
        <button type="button" class="map-ctrl-btn map-ctrl-btn--wide" id="map-3d-reset" title="Reset sudut kamera" aria-label="Reset sudut kamera">Reset</button>
      </div>
    </div>

    <!-- Level C: Interactive 2D Architectural SVG Floor Plan -->
    <div class="map-canvas-panel map-2d-panel" id="map-2d-panel" hidden>
      <div class="map-2d-status-bar" id="map-2d-status-bar">
        <span class="status-chip chip-published font-mono" id="map-floor-source-badge">Lantai 3</span>
        <span class="map-2d-source-note" id="map-floor-source-note">Denah Lantai Gedung 2 Kampus K</span>
      </div>

      <div class="map-2d-svg-viewport" id="map-2d-viewport">
        <svg
          id="campus-floor-svg"
          class="map-floor-svg"
          viewBox="0 0 1000 1240"
          preserveAspectRatio="xMidYMid meet"
          role="img"
          aria-label="Denah Lantai Interaktif Gedung 2 Universitas Gunadarma Kampus K"
        ></svg>
      </div>

      <div class="map-hover-pill" id="map-2d-hover-tooltip" hidden></div>

      <!-- 2D Pan & Zoom Controls -->
      <div class="map-canvas-controls" role="group" aria-label="Kontrol zoom denah 2D">
        <button type="button" class="map-ctrl-btn" id="map-2d-zoom-in" title="Perbesar denah" aria-label="Perbesar denah">+</button>
        <button type="button" class="map-ctrl-btn" id="map-2d-zoom-out" title="Perkecil denah" aria-label="Perkecil denah">&minus;</button>
        <button type="button" class="map-ctrl-btn map-ctrl-btn--wide" id="map-2d-reset" title="Reset tampilan denah" aria-label="Reset tampilan denah">Fit</button>
        <button type="button" class="map-ctrl-btn map-ctrl-btn--wide" id="map-2d-back-3d" title="Kembali ke model 3D gedung" aria-label="Kembali ke model 3D gedung">3D</button>
      </div>
    </div>

    <!-- Level D: Contextual Info Drawer / Panel -->
    <aside class="map-info-drawer" id="map-info-drawer" hidden aria-live="polite" aria-label="Informasi ruangan terpilih">
      <div class="map-info-head">
        <div>
          <span class="font-mono map-room-code-badge" id="map-info-code">K2-3SEK</span>
          <span class="badge-tag ms-1" id="map-info-cat-badge">Ruangan / Sekdos</span>
        </div>
        <button type="button" class="map-close-btn" id="map-info-close" aria-label="Tutup panel informasi ruangan">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>

      <h2 class="h5 fw-bold font-display mt-2 mb-1" id="map-info-name">Sekretariat Dosen (Sekdos)</h2>
      <p class="small tt-muted mb-3" id="map-info-desc"></p>

      <dl class="map-info-specs">
        <div class="map-spec-row">
          <dt>Gedung</dt>
          <dd id="map-info-building">Gedung 2 Kampus K</dd>
        </div>
        <div class="map-spec-row">
          <dt>Lantai</dt>
          <dd id="map-info-floor">Lantai 3</dd>
        </div>
        <div class="map-spec-row">
          <dt>Kategori</dt>
          <dd id="map-info-category">Ruangan / Sekdos</dd>
        </div>
        <div class="map-spec-row">
          <dt>Status</dt>
          <dd id="map-info-status">Tersedia</dd>
        </div>
      </dl>

      <div class="map-info-provenance small" id="map-info-provenance"></div>

      <div class="map-info-footer">
        <a href="<?= e(url('/browse.php')) ?>" class="btn-tt btn-tt-secondary btn-tt-sm w-100" id="map-info-browse-link">
          Telusuri Laporan Lost &amp; Found (<?= (int)($activeReportsCount ?? 0) ?>) &rarr;
        </a>
      </div>
    </aside>
  </div>

  <!-- Compact Bottom Architectural Legend -->
  <footer class="map-legend-strip" aria-label="Legenda simbol denah lantai Gedung 2">
    <div class="map-legend-group">
      <span class="map-legend-item"><i class="map-swatch map-swatch--class"></i>Kelas</span>
      <span class="map-legend-item"><i class="map-swatch map-swatch--facility"></i>Praktikum / Perpus / Musholla</span>
      <span class="map-legend-item"><i class="map-swatch map-swatch--auditorium"></i>Auditorium &amp; Panggung</span>
      <span class="map-legend-item"><i class="map-swatch map-swatch--office"></i>Lobi / Security / Ruangan / Sekdos</span>
      <span class="map-legend-item"><i class="map-swatch map-swatch--core"></i>Lift / Tangga / Toilet</span>
      <span class="map-legend-item"><i class="map-swatch map-swatch--lot"></i>Tanah Kosong (Luar)</span>
    </div>
    <div class="map-legend-hint small font-mono">
      Bentuk L-Terbalik &bull; Utara di Atas &bull; Gedung 1 Tahap Berikutnya
    </div>
  </footer>
</section>

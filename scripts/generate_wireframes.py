import os

wireframes = {
    'landing.svg': 'WIREFRAME: LANDING PAGE',
    'browse.svg': 'WIREFRAME: BROWSE & FILTER CATALOG',
    'item-detail.svg': 'WIREFRAME: ITEM DETAILS & CLAIM CTA',
    'create-report.svg': 'WIREFRAME: CREATE REPORT (LOST & FOUND)',
    'student-dashboard.svg': 'WIREFRAME: STUDENT DASHBOARD',
    'admin-dashboard.svg': 'WIREFRAME: ADMINISTRATOR CONTROL PANEL',
    'claim-verification.svg': 'WIREFRAME: CLAIM VERIFICATION INTERFACE'
}

out_dir = os.path.join('docs', 'wireframes')
os.makedirs(out_dir, exist_ok=True)

for fname, title in wireframes.items():
    svg = f'''<svg xmlns="http://www.w3.org/2000/svg" width="900" height="600" viewBox="0 0 900 600">
  <rect width="100%" height="100%" fill="#fcfbf7"/>
  <rect x="20" y="20" width="860" height="560" rx="8" fill="none" stroke="#dcd8cc" stroke-width="2"/>
  
  <!-- Header Bar -->
  <rect x="20" y="20" width="860" height="50" fill="#f4f1e8" stroke="#dcd8cc" stroke-width="1"/>
  <text x="45" y="52" font-family="serif" font-size="20" fill="#234a3c" font-weight="bold">TitikTemu</text>
  <rect x="720" y="32" width="130" height="26" rx="4" fill="#234a3c"/>
  <text x="785" y="49" font-family="sans-serif" font-size="11" fill="#ffffff" text-anchor="middle">+ Lapor Barang</text>

  <!-- Title Badge -->
  <rect x="45" y="90" width="400" height="32" rx="4" fill="#e8efe9"/>
  <text x="55" y="112" font-family="monospace" font-size="14" fill="#234a3c" font-weight="bold">{title}</text>

  <!-- Mockup Sections -->
  <rect x="45" y="140" width="520" height="220" rx="6" fill="#f4f1e8" stroke="#dcd8cc"/>
  <rect x="65" y="165" width="280" height="28" rx="4" fill="#234a3c" opacity="0.8"/>
  <rect x="65" y="205" width="420" height="14" rx="2" fill="#a8b7a6"/>
  <rect x="65" y="228" width="380" height="14" rx="2" fill="#a8b7a6"/>
  <rect x="65" y="270" width="160" height="40" rx="4" fill="#d9694b"/>
  <text x="145" y="295" font-family="sans-serif" font-size="13" fill="#ffffff" text-anchor="middle">Aksi Utama</text>

  <!-- Sidebar Mockup -->
  <rect x="585" y="140" width="270" height="410" rx="6" fill="#ffffff" stroke="#dcd8cc"/>
  <rect x="605" y="160" width="230" height="30" rx="4" fill="#e8efe9"/>
  <text x="720" y="180" font-family="sans-serif" font-size="12" fill="#234a3c" text-anchor="middle" font-weight="bold">Panel Operasional</text>
  <rect x="605" y="205" width="230" height="100" rx="4" fill="#fcfbf7" stroke="#dcd8cc"/>
  <rect x="605" y="320" width="230" height="100" rx="4" fill="#fcfbf7" stroke="#dcd8cc"/>
  <rect x="605" y="440" width="230" height="40" rx="4" fill="#234a3c"/>

  <!-- Content Grid Mockup -->
  <rect x="45" y="380" width="250" height="170" rx="6" fill="#ffffff" stroke="#dcd8cc"/>
  <rect x="45" y="380" width="250" height="90" fill="#e8efe9"/>
  <rect x="315" y="380" width="250" height="170" rx="6" fill="#ffffff" stroke="#dcd8cc"/>
  <rect x="315" y="380" width="250" height="90" fill="#e8efe9"/>

  <!-- Footer Watermark -->
  <text x="450" y="585" font-family="monospace" font-size="11" fill="#777f77" text-anchor="middle">TITIKTEMU UI/UX ARCHITECTURE &bull; EDITORIAL CAMPUS ARCHIVE SPECIFICATION</text>
</svg>'''
    with open(os.path.join(out_dir, fname), 'w', encoding='utf-8') as f:
        f.write(svg)

print("Generated all 7 wireframe SVGs.")

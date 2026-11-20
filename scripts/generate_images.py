import os

images = {
    'demo_iphone13.svg': ('#1e3d59', '#17b978', 'iPhone 13 Pro', 'Sierra Blue 128GB'),
    'demo_wallet.svg': ('#4a3933', '#d9694b', 'Dompet Pria', 'Eiger Genuine Leather'),
    'demo_laptop.svg': ('#2c3e50', '#3498db', 'ASUS VivoBook', 'Silver 14-inch'),
    'demo_keys.svg': ('#34495e', '#e67e22', 'Kunci Honda', 'Smartkey & Leather Fob'),
    'demo_idcard.svg': ('#16a085', '#2ecc71', 'Kartu Mahasiswa', 'KTM Universitas'),
    'demo_backpack.svg': ('#2c3e50', '#8e44ad', 'Tas Ransel', 'Jansport Navy Pack'),
    'demo_tumbler.svg': ('#7f8c8d', '#bdc3c7', 'Tumbler 32oz', 'Hydro Flask White'),
    'demo_headphone.svg': ('#2c3e50', '#e74c3c', 'Sony Wireless', 'WH-1000XM4 ANC'),
    'demo_hoodie.svg': ('#7f8c8d', '#95a5a6', 'Hoodie Fleece', 'Uniqlo Light Gray'),
    'demo_smartwatch.svg': ('#1a252f', '#1abc9c', 'Galaxy Watch 4', 'Samsung 44mm Black'),
    'demo_evidence.svg': ('#27ae60', '#2ecc71', 'Bukti Kepemilikan', 'Dokumen / Faktur Valid'),
    'placeholder.svg': ('#95a5a6', '#bdc3c7', 'TitikTemu', 'Foto Arsip Barang')
}

out_dir = os.path.join('public', 'assets', 'images')
os.makedirs(out_dir, exist_ok=True)

for fname, (bg, accent, title, sub) in images.items():
    svg_content = f'''<svg xmlns="http://www.w3.org/2000/svg" width="600" height="450" viewBox="0 0 600 450">
  <rect width="100%" height="100%" fill="{bg}"/>
  <rect x="30" y="30" width="540" height="390" rx="12" fill="none" stroke="{accent}" stroke-width="2" stroke-dasharray="6 6" opacity="0.4"/>
  <circle cx="300" cy="180" r="56" fill="{accent}" opacity="0.2"/>
  <text x="300" y="190" font-family="ui-monospace, monospace" font-size="42" fill="{accent}" text-anchor="middle" font-weight="bold">✦</text>
  <text x="300" y="280" font-family="sans-serif" font-size="24" fill="#ffffff" font-weight="bold" text-anchor="middle" letter-spacing="0.05em">{title}</text>
  <text x="300" y="315" font-family="monospace" font-size="15" fill="#dcd8cc" text-anchor="middle">{sub}</text>
  <text x="300" y="380" font-family="monospace" font-size="12" fill="#a8b7a6" text-anchor="middle" letter-spacing="0.1em">TITIKTEMU &bull; CAMPUS LOST &amp; FOUND</text>
</svg>'''
    with open(os.path.join(out_dir, fname), 'w', encoding='utf-8') as f:
        f.write(svg_content)

print("Successfully generated all 12 SVG demo images.")

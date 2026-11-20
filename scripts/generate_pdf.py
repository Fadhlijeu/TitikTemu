import os
import sys
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak, KeepTogether, HRFlowable
)
from reportlab.pdfgen import canvas

class NumberedCanvas(canvas.Canvas):
    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self._saved_page_states = []

    def showPage(self):
        self._saved_page_states.append(dict(self.__dict__))
        self._startPage()

    def save(self):
        num_pages = len(self._saved_page_states)
        for state in self._saved_page_states:
            self.__dict__.update(state)
            self.draw_page_number(num_pages)
            canvas.Canvas.showPage(self)
        canvas.Canvas.save(self)

    def draw_page_number(self, page_count):
        if self._pageNumber > 1:
            self.saveState()
            self.setFont("Helvetica", 9)
            self.setFillColor(colors.HexColor("#777f77"))
            # Header rule
            self.setStrokeColor(colors.HexColor("#dcd8cc"))
            self.setLineWidth(0.5)
            self.line(54, A4[1] - 40, A4[0] - 54, A4[1] - 40)
            self.drawString(54, A4[1] - 34, "TitikTemu — Laporan Proyek Pemrograman Berbasis Web")

            # Footer rule
            self.line(54, 45, A4[0] - 54, 45)
            page_text = f"Halaman {self._pageNumber} dari {page_count}"
            self.drawRightString(A4[0] - 54, 32, page_text)
            self.drawString(54, 32, "Institut / Universitas — Jurusan Informatika / Sistem Informasi")
            self.restoreState()

def build_pdf():
    pdf_path = os.path.join("docs", "laporan-proyek.pdf")
    os.makedirs(os.path.dirname(pdf_path), exist_ok=True)

    doc = SimpleDocTemplate(
        pdf_path,
        pagesize=A4,
        leftMargin=54,
        rightMargin=54,
        topMargin=54,
        bottomMargin=54
    )

    styles = getSampleStyleSheet()

    # Custom styles
    title_style = ParagraphStyle(
        'CoverTitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=24,
        leading=30,
        alignment=1, # Center
        textColor=colors.HexColor('#234a3c')
    )

    subtitle_style = ParagraphStyle(
        'CoverSubtitle',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=13,
        leading=18,
        alignment=1,
        textColor=colors.HexColor('#1e2a25')
    )

    h1_style = ParagraphStyle(
        'Heading1Custom',
        parent=styles['Heading1'],
        fontName='Helvetica-Bold',
        fontSize=15,
        leading=20,
        textColor=colors.HexColor('#234a3c'),
        spaceBefore=14,
        spaceAfter=6,
        keepWithNext=True
    )

    h2_style = ParagraphStyle(
        'Heading2Custom',
        parent=styles['Heading2'],
        fontName='Helvetica-Bold',
        fontSize=12,
        leading=16,
        textColor=colors.HexColor('#1e2a25'),
        spaceBefore=10,
        spaceAfter=4,
        keepWithNext=True
    )

    body_style = ParagraphStyle(
        'BodyCustom',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=9.5,
        leading=14.5,
        textColor=colors.HexColor('#1e2a25'),
        spaceAfter=6,
        alignment=4 # Justify
    )

    bullet_style = ParagraphStyle(
        'BulletCustom',
        parent=body_style,
        leftIndent=15,
        firstLineIndent=-10,
        spaceAfter=4
    )

    code_style = ParagraphStyle(
        'CodeCustom',
        parent=styles['Normal'],
        fontName='Courier',
        fontSize=8.5,
        leading=11,
        textColor=colors.HexColor('#234a3c'),
        backColor=colors.HexColor('#f4f1e8'),
        spaceBefore=4,
        spaceAfter=6,
        leftIndent=10,
        rightIndent=10
    )

    story = []

    # ==================== COVER PAGE ====================
    story.append(Spacer(1, 40))
    story.append(Paragraph("LAPORAN AKADEMIK TUGAS BESAR<br/>PEMROGRAMAN BERBASIS WEB", title_style))
    story.append(Spacer(1, 15))
    story.append(HRFlowable(width="60%", thickness=2, color=colors.HexColor('#d9694b'), spaceAfter=15, spaceBefore=0))
    story.append(Paragraph("<b>TITIKTEMU: SISTEM INFORMASI TERPUSAT MANAJEMEN BARANG HILANG DAN TEMUAN DI LINGKUNGAN KAMPUS</b>", subtitle_style))
    story.append(Spacer(1, 20))
    story.append(Paragraph("<i>Arsitektur Modular PHP Native 8.x, Relational Database MySQL 3NF, dan Desain Campus Archive</i>", ParagraphStyle('ItalicSub', parent=subtitle_style, fontSize=10, textColor=colors.HexColor('#777f77'))))

    story.append(Spacer(1, 120))

    meta_text = """
    <b>Disusun Oleh:</b><br/>
    Nama Mahasiswa: Muhammad Fadhlur<br/>
    Program Studi: Sistem Informasi / Teknik Informatika<br/>
    Mata Kuliah: Pemrograman Berbasis Web<br/>
    Dosen Pengampu: Dosen Pembina Mata Kuliah PBW<br/>
    Tahun Akademik: 2026 / 2027<br/>
    Status Aplikasi: Selesai Penuh (Fullstack Production-Ready Localhost)
    """
    story.append(Paragraph(meta_text, ParagraphStyle('MetaStyle', parent=body_style, alignment=1, leading=18)))

    story.append(PageBreak())

    # ==================== BAB I ====================
    story.append(Paragraph("BAB I: PENDAHULUAN", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))
    
    story.append(Paragraph("<b>1.1 Latar Belakang</b>", h2_style))
    story.append(Paragraph(
        "Aktivitas civitas akademika di kampus melibatkan mobilitas ribuan mahasiswa, dosen, dan staf di berbagai fasilitas fisik (gedung kuliah, laboratorium, perpustakaan, kantin komunal, masjid, serta sarana olahraga). Tingginya mobilitas tersebut berbanding lurus dengan tingginya frekuensi insiden barang hilang maupun tertinggal.",
        body_style
    ))
    story.append(Paragraph(
        "Kanal komunikasi konvensional seperti grup obrolan WhatsApp dan pengumuman lisan memiliki kelemahan fatal: informasi mudah tertimbun percakapan lain, tidak ada penataan kategori dan filter lokasi gedung, serta tidak tersedianya mekanisme verifikasi kepemilikan formal sehingga rentan salah serah terima atau klaim palsu. Sistem <b>TitikTemu</b> dibangun sebagai pusat arsip digital untuk memecahkan persoalan tersebut secara terpusat dan akuntabel.",
        body_style
    ))

    story.append(Paragraph("<b>1.2 Tujuan Proyek</b>", h2_style))
    story.append(Paragraph("• Mengembangkan aplikasi web dinamis berbasis PHP Native 8.x dan MySQL/MariaDB dengan struktur modular berorientasi SDLC.", bullet_style))
    story.append(Paragraph("• Menerapkan antarmuka pengguna ramah pengguna bertema <i>Campus Archive / Editorial Utility</i> yang bersih dari pola generic AI.", bullet_style))
    story.append(Paragraph("• Mengimplementasikan operasi CRUD penuh terhubung basis data dengan normalisasi 3NF dan integritas foreign key ketat.", bullet_style))
    story.append(Paragraph("• Menerapkan keamanan web tingkat tinggi (PDO Prepared Statements, proteksi CSRF, sanitasi output, validasi MIME file upload).", bullet_style))

    story.append(Paragraph("<b>1.3 Batasan Masalah & Strict Constraints</b>", h2_style))
    story.append(Paragraph(
        "Aplikasi dijalankan pada lingkungan server lokal (Localhost Apache, PHP 8.x, MySQL/MariaDB PDO). Sistem ini <b>sepenuhnya tidak bergantung pada API kecerdasan buatan (No External AI API, No Machine Learning, No Vector DB)</b>. Seluruh operasi pencarian dan rekomendasi mengandalkan aturan deterministik SQL dan kamus sinonim terkurasi.",
        body_style
    ))

    # ==================== BAB II ====================
    story.append(Spacer(1, 10))
    story.append(Paragraph("BAB II: ANALISIS KEBUTUHAN SISTEM", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))

    story.append(Paragraph("<b>2.1 Analisis Peran Pengguna (User Roles)</b>", h2_style))
    story.append(Paragraph("• <b>Visitor:</b> Pengunjung publik belum login. Dapat melihat katalog arsip, mencari barang, memfilter kategori/lokasi, dan membaca detail barang publik.", bullet_style))
    story.append(Paragraph("• <b>Student (Mahasiswa):</b> Pengguna terdaftar. Dapat membuat laporan barang hilang & temuan, mengunggah hingga 4 foto, mengisi catatan ciri rahasia, mengelola laporan miliknya, serta mengajukan klaim barang temuan beserta berkas bukti.", bullet_style))
    story.append(Paragraph("• <b>Administrator:</b> Pengelola sistem. Memoderasi seluruh laporan, meninjau dan memverifikasi bukti klaim kepemilikan, mengelola master kategori & lokasi, serta mengaudit riwayat aktivitas sistem.", bullet_style))

    story.append(Paragraph("<b>2.2 Matriks Kebutuhan Fungsional (MoSCoW)</b>", h2_style))
    
    fr_data = [
        ["ID", "Kebutuhan Fungsional", "Peran", "Prioritas"],
        ["FR-01", "Registrasi & Login Akun dengan Hash BCrypt & Sesi Aman", "Visitor / Student", "MUST"],
        ["FR-02", "Pembuatan Laporan Barang Hilang & Barang Temuan", "Student", "MUST"],
        ["FR-03", "Unggah Multi-Foto (Maks 4 foto, maks 5MB, JPG/PNG/WebP)", "Student", "MUST"],
        ["FR-04", "Kolom Ciri Rahasia Terisolasi (Private Details)", "Student, Admin", "MUST"],
        ["FR-05", "Katalog Publik Berpaginasi dengan Multi-Filter & Urutan", "Semua", "MUST"],
        ["FR-06", "Pencarian Kata Kunci dengan Kamus Ekspansi Sinonim Manual", "Semua", "MUST"],
        ["FR-07", "Pengajuan Klaim Kepemilikan Barang Temuan + Upload Bukti", "Student", "MUST"],
        ["FR-08", "Verifikasi Klaim oleh Admin (Approve / Reject) Transaksi Atomik", "Admin", "MUST"],
        ["FR-09", "Manajemen Master Kategori & Lokasi Kampus dengan Guard Relasi", "Admin", "MUST"],
        ["FR-10", "Pencatatan Audit Trail Perubahan Status Barang (Status Histories)", "Sistem", "MUST"]
    ]

    t_fr = Table(fr_data, colWidths=[40, 260, 110, 60])
    t_fr.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#234a3c')),
        ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
        ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
        ('FONTSIZE', (0, 0), (-1, -1), 8),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 4),
        ('TOPPADDING', (0, 0), (-1, -1), 4),
        ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#dcd8cc')),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.HexColor('#ffffff'), colors.HexColor('#fcfbf7')])
    ]))
    story.append(t_fr)

    # ==================== BAB III ====================
    story.append(PageBreak())
    story.append(Paragraph("BAB III: PERANCANGAN SISTEM & BASIS DATA", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))

    story.append(Paragraph("<b>3.1 Arsitektur Aplikasi (Modular MVC)</b>", h2_style))
    story.append(Paragraph(
        "Aplikasi dibangun menggunakan arsitektur Model-View-Controller (MVC) murni tanpa framework pihak ketiga. Kelas <code>Database</code> mengimplementasikan pola Singleton PDO. Seluruh input divalidasi oleh kelas <code>Validator</code>, proteksi CSRF ditangani oleh kelas <code>CSRF</code>, dan sesi aman dikelola oleh kelas <code>Session</code> dan <code>Auth</code>.",
        body_style
    ))

    story.append(Paragraph("<b>3.2 Pembuktian Normalisasi Basis Data (1NF, 2NF, 3NF)</b>", h2_style))
    story.append(Paragraph("• <b>First Normal Form (1NF):</b> Setiap field menyimpan nilai skalar atomik tunggal. Tidak ada repeating groups. Foto-foto laporan didekomposisi ke tabel <code>report_images</code> di mana setiap baris mewakili 1 gambar atomik. Berkas bukti klaim didekomposisi ke <code>claim_evidences</code>.", bullet_style))
    story.append(Paragraph("• <b>Second Normal Form (2NF):</b> Memenuhi 1NF dan setiap tabel memiliki surrogate Primary Key tunggal (<code>id</code> Auto Increment). Tidak ada kunci komposit, sehingga seluruh atribut non-kunci bergantung secara fungsional penuh pada Primary Key.", bullet_style))
    story.append(Paragraph("• <b>Third Normal Form (3NF):</b> Memenuhi 2NF dan bebas dari ketergantungan transitif. Keterangan gedung tidak disimpan di tabel <code>reports</code>, melainkan di tabel <code>locations</code>. Data pengguna tidak diduplikasi pada tabel <code>claims</code>, melainkan direferensikan via Foreign Key <code>claimant_id</code> dan <code>reviewed_by</code>.", bullet_style))

    story.append(Paragraph("<b>3.3 Skema Basis Data Relasional (titiktemu_db)</b>", h2_style))
    
    schema_summary = [
        ["Nama Tabel", "Tanggung Jawab Entitas", "Primary Key", "Foreign Keys"],
        ["users", "Akun pengguna (mahasiswa & admin)", "id (INT)", "None"],
        ["categories", "Klasifikasi kategori barang", "id (INT)", "None"],
        ["locations", "Lokasi spesifik gedung & area kampus", "id (INT)", "None"],
        ["reports", "Laporan barang hilang & temuan", "id (INT)", "user_id, category_id, location_id"],
        ["report_images", "Berkas foto barang (1:N atomik)", "id (INT)", "report_id (ON DELETE CASCADE)"],
        ["claims", "Pengajuan klaim kepemilikan", "id (INT)", "report_id, claimant_id, reviewed_by"],
        ["claim_evidences", "Dokumen bukti kepemilikan (1:N)", "id (INT)", "claim_id (ON DELETE CASCADE)"],
        ["status_histories", "Jejak audit siklus status barang", "id (INT)", "report_id, actor_id"],
        ["search_synonyms", "Kamus pemetaan sinonim kata kunci", "id (INT)", "None"]
    ]

    t_schema = Table(schema_summary, colWidths=[90, 190, 70, 120])
    t_schema.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#234a3c')),
        ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
        ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
        ('FONTSIZE', (0, 0), (-1, -1), 8),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 4),
        ('TOPPADDING', (0, 0), (-1, -1), 4),
        ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#dcd8cc')),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.HexColor('#ffffff'), colors.HexColor('#fcfbf7')])
    ]))
    story.append(t_schema)

    # ==================== BAB IV ====================
    story.append(Spacer(1, 10))
    story.append(Paragraph("BAB IV: IMPLEMENTASI SISTEM", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))

    story.append(Paragraph("<b>4.1 Perlindungan Keamanan & Prepared Statements</b>", h2_style))
    story.append(Paragraph(
        "Aplikasi menjamin integritas data dan keamanan aplikasi melalui prinsip defensif berlapis: "
        "(1) Seluruh manipulasi database menggunakan Prepared Statements PDO tanpa perangkaian string langsung. "
        "(2) Password pengguna diamankan dengan <code>password_hash()</code> BCrypt. "
        "(3) Token CSRF acak 32-byte memvalidasi setiap form POST. "
        "(4) Seluruh variabel keluaran di-escape dengan <code>htmlspecialchars()</code> untuk mencegah XSS. "
        "(5) File upload diverifikasi tipe MIME-nya di server menggunakan <code>finfo_file()</code>.",
        body_style
    ))

    story.append(Paragraph("<b>4.2 Transaksi Atomik Persetujuan Klaim</b>", h2_style))
    story.append(Paragraph(
        "Saat administrator menyetujui klaim kepemilikan, sistem mengeksekusi 5 langkah di dalam transaksi PDO (<code>beginTransaction</code>): "
        "(1) Klaim diubah statusnya menjadi <code>approved</code>. "
        "(2) Status barang temuan dialihkan ke <code>returned</code>. "
        "(3) Laporan barang hilang terkait ditandai <code>resolved</code>. "
        "(4) Klaim pending lain yang bersaing ditolak otomatis dengan catatan resmi. "
        "(5) Log audit dicatat di tabel <code>status_histories</code>. Jika terjadi kegagalan, seluruh perubahan di-<code>rollBack</code> seketika.",
        body_style
    ))

    # ==================== BAB V ====================
    story.append(PageBreak())
    story.append(Paragraph("BAB V: PENGUJIAN SISTEM (TESTING)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))

    story.append(Paragraph("<b>5.1 Hasil Pengujian Black-Box & Integrasi Otomatis</b>", h2_style))
    story.append(Paragraph(
        "Pengujian fungsional dan keamanan dijalankan melalui skrip otomatis <code>tests/run_tests.php</code> yang mengevaluasi skenario nyata. Hasil evaluasi mencatat <b>17 Passed dari 17 Skenario (Tingkat Kelulusan 100%)</b>.",
        body_style
    ))

    test_data = [
        ["ID", "Skenario Uji", "Aksi / Input", "Hasil yang Diharapkan", "Status"],
        ["TC-01", "Registrasi Akun", "Input nama, email, password", "Akun tersimpan dengan hash BCrypt", "PASS"],
        ["TC-02", "Login Valid", "Email dan sandi yang benar", "Sesi terautentikasi dibuat", "PASS"],
        ["TC-03", "Login Sandi Salah", "Email benar, sandi keliru", "Autentikasi ditolak aman", "PASS"],
        ["TC-04", "Logout Pengguna", "Trigger aksi logout", "Sesi dihancurkan seketika", "PASS"],
        ["TC-05", "Lapor Barang Hilang", "Form hilang terisi lengkap", "Laporan tersimpan di database", "PASS"],
        ["TC-06", "Lapor Barang Temuan", "Form temuan + ciri rahasia", "Tersimpan dengan private details", "PASS"],
        ["TC-07", "Proteksi Ciri Rahasia", "Akses publik ke detail barang", "Field ciri rahasia disaring", "PASS"],
        ["TC-08", "Kamus Sinonim", "Cari kata 'dompet'", "Klausa diekspansi ke 'wallet'", "PASS"],
        ["TC-09", "Filter Jenis Laporan", "Filter type=lost", "Hanya barang hilang ditampilkan", "PASS"],
        ["TC-10", "Edit Laporan Milik Sendiri", "Ubah judul & deskripsi laporan", "Perubahan tersimpan akurat", "PASS"],
        ["TC-11", "Pengajuan Klaim", "Mahasiswa ajukan klaim", "Klaim tersimpan status pending", "PASS"],
        ["TC-12", "Pencegahan Klaim Ganda", "Ajukan klaim kedua", "Sistem tolak klaim ganda", "PASS"],
        ["TC-13", "Persetujuan Klaim Atomik", "Admin setujui klaim", "Status returned & resolved serentak", "PASS"],
        ["TC-14", "Audit Log Status History", "Setiap transisi status", "Riwayat tercatat di status_histories", "PASS"],
        ["TC-15", "Validasi Keamanan CSRF", "Submit dengan token palsu", "Permintaan ditolak seketika", "PASS"],
        ["TC-16", "Validasi Form Kosong", "Submit data tidak lengkap", "Pesan galat spesifik dimunculkan", "PASS"],
        ["TC-17", "Guard Hapus Kategori", "Hapus kategori yang dipakai", "Penghapusan ditolak demi FK", "PASS"]
    ]

    t_test = Table(test_data, colWidths=[35, 115, 140, 140, 40])
    t_test.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#234a3c')),
        ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
        ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
        ('FONTSIZE', (0, 0), (-1, -1), 7.5),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 3),
        ('TOPPADDING', (0, 0), (-1, -1), 3),
        ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#dcd8cc')),
        ('TEXTCOLOR', (-1, 1), (-1, -1), colors.HexColor('#137333')),
        ('FONTNAME', (-1, 1), (-1, -1), 'Helvetica-Bold'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.HexColor('#ffffff'), colors.HexColor('#fcfbf7')])
    ]))
    story.append(t_test)

    # ==================== BAB VI & VII ====================
    story.append(Spacer(1, 10))
    story.append(Paragraph("BAB VI: PENERAPAN & PEMELIHARAAN", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))
    story.append(Paragraph(
        "Website TitikTemu siap dijalankan langsung di server lokal Apache (XAMPP / Laragon). Database diimpor melalui phpMyAdmin menggunakan berkas <code>database/titiktemu.sql</code>. Demo akun pengujian telah disediakan: Administrator (<code>admin@titiktemu.test</code> / <code>admin123</code>) dan Mahasiswa (<code>student@titiktemu.test</code> / <code>student123</code>). Untuk produksi masa depan, sistem dapat di-deploy ke Ubuntu Linux VPS dengan Nginx, PHP-FPM 8.3, SSL Let's Encrypt, dan pencadangan database harian.",
        body_style
    ))

    story.append(Spacer(1, 10))
    story.append(Paragraph("BAB VII: KESIMPULAN", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor('#dcd8cc'), spaceAfter=8, spaceBefore=0))
    story.append(Paragraph(
        "Proyek pengembangan aplikasi web <b>TitikTemu</b> telah berhasil diselesaikan secara utuh dan memenuhi seluruh spesifikasi tugas besar. Sistem berhasil memecahkan permasalahan pencarian barang hilang di kampus melalui platform terpusat yang aman, transparan, ternormalisasi 3NF, serta bebas dari ketergantungan AI eksternal yang rapuh.",
        body_style
    ))

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Successfully generated academic PDF report at: {pdf_path}")

if __name__ == "__main__":
    build_pdf()

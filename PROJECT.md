# Documentation Project: Web-Based E-CRM & B2B/B2C Manufacturing Ecosystem
**Studi Kasus:** Perancangan Sistem E-CRM pada CV Griya Alam Mulia (Cileungsi, Bogor)
**Teknologi:** Laravel 10.x, Tailwind CSS, JavaScript (Vanilla/Alpine.js), MySQL

---

## 1. LATAR BELAKANG & TUJUAN RE-ENGINEERING (BPR)
Berdasarkan analisis terhadap CV Griya Alam Mulia (perusahaan manufaktur *metal forming*, *dies*, *jig*, *nut*, *adjuster*, *clamper*, *cam*, dan suku cadang kendaraan), ditemukan kelemahan struktural yang kritis:
1. **Single Customer Dependence:** Operasional perusahaan hampir sepenuhnya bergantung pada satu pelanggan tetap yang memberikan *Purchase Order* (PO) setiap bulan. Jika pelanggan tersebut berhenti, bisnis terancam gulung tikar.
2. **Kanal Operasional Manual:** Pengelolaan hubungan pelanggan, penanganan keluhan (*feedback*), dan permintaan informasi masih menggunakan media konvensional seperti WhatsApp, email, dan fax dengan staf operator yang sangat terbatas. Data komunikasi tersebar dan riwayat transaksi sulit dilacak.

### Tujuan Sistem Baru (E-CRM + E-Commerce B2B/B2C)
Melakukan *Business Process Reengineering* (BPR) dengan membangun platform digital berbasis website yang mengadopsi konsep **Framework of Dynamic CRM** (Acquisition, Retention, Expansion) dipadukan dengan *Instant Quoting & Order Tracking Engine* ala platform manufaktur global (**Xometry**). Sistem ini memfasilitasi Pelanggan Perorangan, Pelanggan Perusahaan (PT), serta Supplier Bahan Baku dalam satu ekosistem terpadu.

---

## 2. DETAIL TECH STACK & ARSITEKTUR SISTEM

### Backend Framework: Laravel 10.x
* **Eloquent ORM:** Untuk memetakan dan memanipulasi relasi database antara data pengguna, dokumen RFQ, PO, item produksi, dan tiket komplain.
* **Keamanan Bawaan:** Proteksi otomatis terhadap celah keamanan siber seperti *SQL Injection*, *Cross-Site Request Forgery (CSRF)*, dan *Cross-Site Scripting (XSS)*.
* **Laravel Breeze:** Sebagai fondasi sistem autentikasi instan (*Login, Register, Password Reset*) berbasis Tailwind CSS.
* **Package Barryvdh/Laravel-DomPDF:** Untuk men-generate dokumen surat penawaran (*Quotation*) resmi menjadi file PDF yang siap diunduh oleh klien korporat.

### Frontend Framework & Styling: Tailwind CSS
* Menggunakan pendekatan *utility-first* untuk membangun antarmuka panel dashboard yang bersih, minimalis, responsif, dan ringan.

### Interaktivitas Client-Side: JavaScript (Vanilla / Alpine.js)
* Digunakan untuk menangani komponen *multi-step form* pada proses pengajuan RFQ, *floating quick chat widget*, serta pembaruan bilah kemajuan progres produksi secara dinamis.

### Database Management System: MySQL
* Berfungsi sebagai media penyimpanan relasional untuk merekam seluruh transaksi, data multi-peran, dan log komunikasi E-CRM.

---

## 3. BLUEPRINT 3 TAHAP PENGEMBANGAN DAN DETAIL FITUR

### TAHAP 1: Modul Portal Publik, Registrasi Multi-Role & Retensi Konten
Fokus pada fase **Acquisition** (Menarik minat klien baru) dan **Retention** (Membangun kepercayaan awal).

#### A. Fitur Halaman Publik (Sebelum Login)
1. **Hero Section dengan Call to Action (CTA):** Area utama dengan tipografi tebal persuasif dan tombol mencolok `"Ajukan Penawaran Instan (RFQ)"` untuk mengarahkan pengunjung ke halaman registrasi.
2. **Katalog Kapabilitas Produksi (Grid Tailwind):** Galeri interaktif yang memamerkan jenis komponen logam yang bisa diproduksi serta spesifikasi kapasitas mesin pabrik.
3. **Live Counter Statistics (Social Proof):** Komponen teks bergerak dinamis yang menampilkan total akumulasi data riil, contoh: `150+ Mitra PT Terdaftar | 500k+ Komponen Terproduksi`.
4. **Halaman Profil Perusahaan Resmi:** Menjabarkan sejarah, legalitas hukum (CV), sertifikasi industri, dan peta lokasi pabrik di Cileungsi untuk analisis nilai hubungan.
5. **Halaman News & Article:** Wadah publikasi pembaruan informasi internal, jadwal operasional hari raya, atau artikel seputar teknologi manufaktur.
6. **Floating Chat Widget:** Tombol melayang di pojok kanan bawah yang menyediakan menu bantuan cepat (*FAQ*) atau tautan ke kontak darurat admin.

#### B. Fitur Autentikasi & Registrasi Multi-Role
Modifikasi registrasi default Laravel Breeze dengan memisahkan kolom input berdasarkan tipe akun (`user_type`):
* **Pelanggan Perorangan:** Input Nama Lengkap, Email, Nomor WhatsApp, dan Alamat Rumah.
* **Pelanggan Perusahaan (PT/CV):** Input Nama Lengkap, Email, Nomor WhatsApp + Nama Perusahaan, NPWP Badan Usaha, Alamat Kantor, dan Jabatan/Divisi.
* **Supplier (Mitra Bahan Baku):** Input Nama Toko/PT, Jenis Material Utama (Baja, Besi, Aluminium, dll), Alamat Gudang Material, dan Nomor Kontak Sales.

---

### TAHAP 2: Modul Transaksi Digital (Quotes Engine, Kalkulasi Harga & Penerbitan PO)
Fokus pada integrasi fungsi transaksi manufaktur terkomputerisasi untuk menghilangkan *gap* ketiadaan modul transaksi pada sistem lama.

#### A. Fitur Dashboard Pengguna (Tab "Quotes / RFQ")
1. **Drag & Drop File Uploader:** Komponen interaktif bagi pelanggan untuk mengunggah berkas desain teknik digital, mendukung format `.pdf` (gambar teknik) atau `.dwg` (CAD).
2. **Form Parameter Spesifikasi Teknik:** Input detail setelah berkas diunggah, meliputi:
   * *Proses Manufaktur:* Dropdown pilihan (Metal Forming, Stamping, CNC Machining).
   * *Pilihan Material:* Dropdown pilihan (Baja Karbon, Besi Cor, Aluminium, Stainless Steel, Kuningan).
   * *Dimensi Fisik:* Kolom input Panjang x Lebar x Tinggi (dalam satuan milimeter).
   * *Tingkat Toleransi Mesin:* Opsi pilihan (Standard ±0.1 mm atau Presisi Tinggi ±0.05 mm).
   * *Jumlah Kuantitas:* Input volume order (satuan untuk perorangan, ribuan untuk PT).
3. **Logika Volume Discount (Pricing Engine Backend):** Skrip algoritma Laravel untuk menghitung penurunan harga satuan secara otomatis jika kuantitas komponen yang dipesan semakin besar.
4. **Sistem Unduh Quotation PDF:** Fitur bagi akun Perusahaan (PT) untuk mengunduh dokumen penawaran harga resmi (berkop surat CV Griya Alam Mulia) yang di-generate otomatis oleh Laravel untuk kebutuhan birokrasi persetujuan internal kantor mereka.

#### B. Fitur Dashboard Pengguna (Tab "Orders / Konfirmasi PO")
1. **Form Unggah PO Internal Kantor (Khusus PT):** Tempat bagi divisi *purchasing* klien PT untuk mengunggah berkas Purchase Order (PO) resmi perusahaan mereka sebagai ikatan komitmen hukum pemesanan.
2. **Manajemen Dokumen Invoice & Pembayaran:** Halaman rekapitulasi nominal tagihan, pencatatan uang muka (DP), dan pencatatan jangka waktu Termin Pembayaran (*Term of Payment*) untuk akun korporat.

#### C. Fitur Portal Pengadaan Bahan Baku (Sisi Supplier)
1. **Papan Tender Terbuka Kebutuhan Pabrik:** Halaman di mana Admin CV Griya Alam Mulia memposting jenis material mentah yang stoknya menipis di gudang (contoh: `Dibutuhkan Lembaran Baja Hitam 2mm - 100 Lembar`).
2. **Form Bidding Harga Supplier:** Supplier terdaftar dapat memasukkan penawaran harga material mereka langsung ke dalam sistem untuk ditinjau oleh tim logistik pabrik (*Reverse RFQ*).

---

### TAHAP 3: Modul E-CRM Lanjutan (Tracking Produksi Pabrik & Pusat Layanan Komplain)
Fokus pada fase **Expansion** (Pengembangan Hubungan) untuk menjamin kepuasan pelanggan pasca-penjualan.

#### A. Fitur Pelacakan Produksi (Order Tracking System)
1. **Visual Step Progress Bar (Sisi Klien):** Komponen antarmuka linier (*stepper*) di halaman tab `Orders` milik pelanggan untuk melihat pergerakan fisik barang di lantai produksi secara transparan.
2. **Pengendali Status Produksi (Sisi Admin):** Tombol aksi cepat di panel admin gudang/pabrik untuk memperbarui status pesanan secara *real-time*, yang terdiri dari tahapan logika:
   * `Status 1: Desain Divalidasi` (Gambar teknik disetujui tim engineer).
   * `Status 2: Pembuatan Cetakan (Molding/Dies)` (Penyusunan cetakan besi awal).
   * `Status 3: Produksi Massal (Metal Forming)` (Proses cetak logam berjalan).
   * `Status 4: Quality Control (QC)` (Penyaringan suku cadang dari cacat produksi).
   * `Status 5: Barang Dikirim / Selesai`.

#### B. Fitur Customer Services & Tiket Keluhan (Sistem E-CRM Utama)
1. **Form Tiket Komplain Terikat PO:** Fitur di mana pelanggan dapat mengajukan keluhan resmi jika mendapati produk cacat. Pelanggan wajib memilih nomor pesanan (PO) yang bermasalah, mengunggah foto bukti cacat produksi, dan menuliskan deskripsi keluhannya.
2. **Live Chat Internal & History Terpusat:** Halaman percakapan interaktif dua arah yang menghubungkan admin dan pelanggan secara langsung di dalam website. Seluruh rekam jejak komunikasi, kritik, dan saran terdokumentasi secara permanen di database MySQL tanpa risiko tercecer.

#### C. Fitur Dashboard Pengelola Konten (Sisi Admin)
1. **Sistem CRUD Berita & Artikel:** Halaman internal bagi admin untuk menulis, menyunting, atau menghapus postingan artikel yang akan tayang di halaman depan (mendukung fitur *Rich Text Editor*).

---

## 4. SPESIFIKASI DATA (RANCANGAN SKEMA DATABASE MYSQL)

Berikut adalah struktur tabel database minimal yang harus dibuat melalui file *Migration* di Laravel untuk mengakomodasi seluruh fitur di atas:

### A. Tabel `users`
Menyimpan data seluruh pengguna aplikasi (Admin, Pelanggan, dan Supplier).
* `id` (BIGINT, Primary Key, Auto Increment)
* `name` (VARCHAR 255)
* `email` (VARCHAR 255, Unique)
* `password` (VARCHAR 255)
* `user_type` (ENUM: `'admin'`, `'perorangan'`, `'perusahaan'`, `'supplier'`)
* `phone_number` (VARCHAR 20)
* `address` (TEXT)
* `company_name` (VARCHAR 255, Nullable) -> *Khusus Akun Perusahaan*
* `company_npwp` (VARCHAR 50, Nullable) -> *Khusus Akun Perusahaan*
* `company_position` (VARCHAR 100, Nullable) -> *Khusus Akun Perusahaan*
* `supplier_material_type` (VARCHAR 255, Nullable) -> *Khusus Akun Supplier*
* `remember_token` (VARCHAR 100, Nullable)
* `timestamps` (created_at, updated_at)

### B. Tabel `rfqs`
Menyimpan data induk pengajuan penawaran harga (*Request for Quotation*).
* `id` (BIGINT, Primary Key, Auto Increment)
* `user_id` (BIGINT, Foreign Key references `users.id` on delete cascade)
* `status` (ENUM: `'pending_review'`, `'quotation_ready'`, `'approved'`, `'rejected'`)
* `setup_molding_fee` (DECIMAL 12,2, Nullable) -> *Diisi oleh Admin*
* `total_components_price` (DECIMAL 12,2, Nullable) -> *Diisi otomatis/Admin*
* `shipping_fee` (DECIMAL 12,2, Nullable) -> *Diisi oleh Admin*
* `grand_total_price` (DECIMAL 12,2, Nullable) -> *Total keseluruhan biaya*
* `quotation_pdf_path` (VARCHAR 255, Nullable) -> *Path file PDF Surat Penawaran resmi*
* `desired_delivery_date` (DATE)
* `timestamps` (created_at, updated_at)

### C. Tabel `rfq_items`
Menyimpan rincian spesifikasi teknis dari komponen yang diajukan dalam satu dokumen RFQ.
* `id` (BIGINT, Primary Key, Auto Increment)
* `rfq_id` (BIGINT, Foreign Key references `rfqs.id` on delete cascade)
* `component_name` (VARCHAR 255)
* `manufacturing_process` (VARCHAR 100) -> *Metal Forming, CNC, dll*
* `material_type` (VARCHAR 100) -> *Baja, Besi, Aluminium, dll*
* `dimension_length` (INT) -> *Satuan milimeter (mm)*
* `dimension_width` (INT) -> *Satuan milimeter (mm)*
* `dimension_height` (INT) -> *Satuan milimeter (mm)*
* `tolerance_level` (VARCHAR 50) -> *Standard / High Precision*
* `quantity` (INT) -> *Jumlah suku cadang yang dipesan*
* `design_file_path` (VARCHAR 255) -> *Path file .pdf / .dwg yang diunggah*
* `price_per_pcs` (DECIMAL 12,2, Nullable) -> *Diisi oleh Admin saat review*
* `timestamps` (created_at, updated_at)

### D. Tabel `orders`
Menyimpan data transaksi transaksi resmi setelah penawaran harga (RFQ) disetujui.
* `id` (BIGINT, Primary Key, Auto Increment)
* `rfq_id` (BIGINT, Foreign Key references `rfqs.id` on delete cascade)
* `user_id` (BIGINT, Foreign Key references `users.id` on delete cascade)
* `po_internal_number` (VARCHAR 100, Nullable) -> *Nomor PO dari kantor klien PT*
* `po_document_path` (VARCHAR 255, Nullable) -> *Path file PDF bukti PO dari klien*
* `payment_status` (ENUM: `'unpaid'`, `'down_payment'`, `'paid_off'`)
* `term_of_payment` (VARCHAR 100, Nullable) -> *Keterangan termin, misal: Net 30*
* `production_status` (ENUM: `'validated'`, `'molding'`, `'mass_production'`, `'quality_control'`, `'shipped'`, `'completed'`)
* `shipping_tracking_number` (VARCHAR 100, Nullable)
* `timestamps` (created_at, updated_at)

### E. Tabel `supplier_tenders`
Menyimpan data postingan kebutuhan material pabrik oleh Admin untuk ditawar supplier.
* `id` (BIGINT, Primary Key, Auto Increment)
* `material_name` (VARCHAR 255) -> *Contoh: Lembaran Baja Hitam 2mm*
* `required_quantity` (INT)
* `status` (ENUM: `'open'`, `'closed'`)
* `due_date` (DATE)
* `timestamps` (created_at, updated_at)

### F. Tabel `supplier_bids`
Menyimpan data harga penawaran yang diajukan oleh supplier terhadap tender material pabrik.
* `id` (BIGINT, Primary Key, Auto Increment)
* `tender_id` (BIGINT, Foreign Key references `supplier_tenders.id` on delete cascade)
* `supplier_id` (BIGINT, Foreign Key references `users.id` on delete cascade)
* `offered_price_per_unit` (DECIMAL 12,2)
* `delivery_estimation_days` (INT)
* `status` (ENUM: `'pending'`, `'accepted'`, `'rejected'`)
* `timestamps` (created_at, updated_at)

### G. Tabel `complaint_tickets`
Menyimpan data tiket komplain resmi E-CRM pelanggan pasca-penjualan.
* `id` (BIGINT, Primary Key, Auto Increment)
* `order_id` (BIGINT, Foreign Key references `orders.id` on delete cascade)
* `user_id` (BIGINT, Foreign Key references `users.id` on delete cascade)
* `subject` (VARCHAR 255)
* `description` (TEXT)
* `attachment_proof_path` (VARCHAR 255, Nullable) -> *Foto bukti komponen cacat*
* `status` (ENUM: `'open'`, `'in_progress'`, `'resolved'`, `'closed'`)
* `timestamps` (created_at, updated_at)

### H. Tabel `complaint_messages`
Menyimpan data teks isi chat percakapan dua arah di dalam tiket komplain (E-CRM Live Chat).
* `id` (BIGINT, Primary Key, Auto Increment)
* `ticket_id` (BIGINT, Foreign Key references `complaint_tickets.id` on delete cascade)
* `sender_id` (BIGINT, Foreign Key references `users.id` on delete cascade)
* `message` (TEXT)
* `timestamps` (created_at, updated_at)

### I. Tabel `articles`
Menyimpan data konten berita dan artikel informasi internal perusahaan.
* `id` (BIGINT, Primary Key, Auto Increment)
* `title` (VARCHAR 255)
* `slug` (VARCHAR 255, Unique)
* `content` (LONGTEXT)
* `image_path` (VARCHAR 255, Nullable)
* `timestamps` (created_at, updated_at)

---

## 5. RENCANA IMPLEMENTASI (WATERFALL ROADMAP TIMELINE)

Proses pengerjaan dibagi menjadi 5 fase berurutan untuk menjamin kualitas kode program:
+------------------------------------+
| 1. INGERENSI & SETUP AWAL          | -> Konfigurasi Laravel, Migrasi DB & Breeze
+------------------------------------+
|
v
+------------------------------------+
| 2. FRONT-END PORTAL & RECOGNITION  | -> Slicing Landing Page & Multi-Role Register
+------------------------------------+
|
v
+------------------------------------+
| 3. PEMBUATAN TRANSAKSI & QUOTES    | -> Logic RFQ Multi-step, Upload CAD & Pricing
+------------------------------------+
|
v
+------------------------------------+
| 4. ENGINE E-CRM & LAYANAN CS       | -> Stepper Tracking Produksi & Chat Komplain
+------------------------------------+
|
v
+------------------------------------+
| 5. VALIDASI & BLACKBOX TESTING     | -> Pengujian Skenario & Validasi Kerangka Kerja
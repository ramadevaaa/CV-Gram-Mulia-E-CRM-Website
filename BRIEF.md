# PANDUAN PROYEK CV GRIYA ALAM MULIA — E-CRM MANUFACTURING PORTAL

> **PENTING: Baca file ini terlebih dahulu sebelum membuat atau memodifikasi halaman apapun.**

---

## 0. Design Guidelines (WAJIB DIIKUTI)

### Prinsip Utama
1. **JANGAN membuat desain generik.** Desain harus terlihat profesional, premium, dan layak untuk perusahaan manufaktur B2B/B2C. Hindari tampilan yang terlalu sederhana, polos, atau mirip template default.
2. **JANGAN menggunakan emoticon / emoji** (contoh: ⚙️, 🔩, 🧊, 📐, ✨, 🔬, 📞, ✉️, 📍, 🏭) di halaman manapun. Semua ikon harus menggunakan **SVG inline profesional** (gaya Heroicons / Lucide).
3. **Referensi layout utama: Xometry.com.** Gunakan sebagai inspirasi tata letak dan nuansa profesional, BUKAN untuk di-copy mentah-mentah. Branding, konten, dan warna tetap milik CV Griya Alam Mulia.

### Skema Warna
| Fungsi | Warna | Tailwind Class |
|---|---|---|
| Primary / CTA / Banner | Biru cerah | `bg-blue-600`, `text-blue-600` |
| Background utama | Putih bersih | `bg-white` |
| Background sekunder | Abu-abu sangat terang | `bg-gray-50` |
| Teks heading | Hitam/gelap | `text-gray-900` |
| Teks body | Abu-abu gelap | `text-gray-600`, `text-gray-700` |
| Teks muted / label | Abu-abu sedang | `text-gray-400`, `text-gray-500` |
| Section gelap (Contact/Footer) | Dark navy / slate | `bg-gray-900`, `bg-gray-950` |
| Section sorotan (Case Studies) | Biru solid | `bg-blue-600` |
| Aksen positif (checkmark, badge) | Hijau | `text-green-500` |

### Tipografi & Ukuran Teks
- **Font utama:** `Inter` via Google Fonts.
- **Heading utama (h1):** `text-4xl` sampai `text-6xl`, `font-extrabold`.
- **Heading section (h2):** `text-3xl` atau `text-4xl`, `font-extrabold`.
- **Heading card (h3/h4):** `text-lg` atau `text-xl`, `font-bold`.
- **Body text:** `text-base` atau `text-sm` (minimum). **JANGAN pernah** gunakan `text-[10px]`, `text-[11px]`, atau `text-[9px]`.
- **Label / caption:** `text-sm` (minimum).

### Ikon
- Gunakan **SVG inline** untuk semua ikon (checkmark, phone, email, lock, upload, arrow, settings, globe, shield, star, dll).
- Contoh sumber referensi gaya: Heroicons (outline), Lucide Icons.
- **Ukuran ikon:** Minimum `w-4 h-4`, umumnya `w-5 h-5` atau `w-6 h-6`.

### Layout Referensi (Mengikuti Struktur Xometry.com)
Urutan section halaman utama (Landing Page):
1. **Top promo banner** — lebar penuh, background biru, teks putih
2. **Navbar** — sticky, background putih, logo kiri, nav links tengah, CTA button kanan
3. **Hero section** — heading besar centered, subtitle, tombol CTA biru, daftar file types, badge sertifikasi, gambar machined parts transparan di sisi kiri-kanan
4. **Statistics counter** — 4 kolom angka besar (warna biru)
5. **Tabbed services** — tab "Layanan / Keunggulan", sidebar kiri list layanan, konten kanan + gambar produk
6. **Case studies** — background biru solid, grid gambar overlay teks, testimonial card putih
7. **Feature cards** — 3 kolom card dengan gambar + overlay gelap + judul
8. **News and Views** — card grid artikel dari database
9. **Get In Touch** — background gelap, info kontak kiri (ikon SVG), form kontak kanan (background putih)
10. **Footer** — background sangat gelap, 4 kolom
11. **Floating chat widget** — tombol bulat gelap (`bg-gray-800`) di pojok kanan bawah, panel muncul di atas tombol

### Dashboard & Halaman Internal
- Gunakan layout `<x-app-layout>` bawaan Laravel Breeze.
- Warna tetap konsisten: biru sebagai primary, putih & abu-abu sebagai base.
- Tabel data: gunakan border, padding yang cukup, teks ukuran `text-sm` minimum.
- Badge status: gunakan warna semantik (hijau = sukses, kuning = pending, merah = gagal/urgent).
- Tombol aksi: `bg-blue-600` untuk primary, `bg-gray-100` atau `border` untuk secondary.

---

Berikut adalah **Rencana Implementasi (*Implementation Plan*)** yang lengkap dan terstruktur untuk membangun website E-CRM Manufaktur CV Griya Alam Mulia ala Xometry. Rencana ini dirancang menggunakan **Metode Waterfall** sesuai dengan metodologi yang ada di laporan kelompokmu, namun disesuaikan dengan *stack* modern dan fitur-fitur mutakhir yang sudah kita diskusikan.

---

## 1. Detail Tech Stack & Architecture

Sebelum masuk ke jadwal pengerjaan, berikut adalah spesifikasi teknologi yang akan kita gunakan di setiap lini aplikasi:

* **Backend Framework:** **Laravel 10.x** (Menyediakan struktur MVC yang kokoh, keamanan bawaan, dan fitur *Eloquent ORM* untuk manipulasi database).
* **Frontend & Styling:** **Tailwind CSS** (Untuk *slicing* antarmuka yang cepat, responsif, dan mirip dengan kebersihan UI Xometry).
* **Interaktivitas UI:** **JavaScript (Vanilla / Alpine.js)** (Untuk menangani form interaktif *multi-step* pada proses RFQ, *floating chat widget*, dan grafik pelacakan tanpa memerlukan *framework* SPA yang berat).
* **Database:** **MySQL** (Penyimpanan relasional untuk mengelola relasi kompleks antara user, berkas RFQ, PO, item produksi, dan tiket komplain).


* **Package Tambahan Laravel (Sangat Direkomendasikan):**
* **Laravel Breeze:** Untuk sistem autentikasi instan (Login, Register, *Password Reset*) yang sudah terintegrasi dengan Tailwind CSS.
* **Barryvdh/Laravel-DomPDF:** Untuk men-*generate* dokumen surat penawaran (*Quotation*) resmi menjadi file PDF yang siap diunduh oleh klien PT.




* **Tools & Environment:** Visual Studio Code, Git & GitHub (untuk kolaborasi tim), dan XAMPP / Laragon sebagai *local server*.



---

## 2. Garis Besar Rencana Implementasi (*Roadmap Timeline*)

Pengerjaan ini dibagi ke dalam 5 tahapan utama mengikuti siklus Waterfall (sesuai metodologi laporanmu):

```
[Tahap 1: Analisis & Inisiasi] ➔ [Tahap 2: Slicing UI & Autentikasi] ➔ [Tahap 3: Logika Transaksi & RFQ] ➔ [Tahap 4: E-CRM & Tracking] ➔ [Tahap 5: Pengujian & Maintenance]

```

---

## 3. Rincian Langkah Demi Langkah (*Step-by-Step Execution*)

### **Tahap 1: Analisis Kebutuhan & Konfigurasi Awal (Requirement & Setup)**

* **Langkah 1.1:** Inisialisasi proyek baru Laravel melalui terminal dan konfigurasi koneksi database MySQL di file `.env`.
* **Langkah 1.2:** Instalasi Laravel Breeze untuk mengaktifkan fitur autentikasi dan jalankan kompilasi aset menggunakan Vite agar Tailwind CSS siap digunakan.
* **Langkah 1.3:** Membuat skema migrasi awal database (`database/migrations`) untuk tabel dasar seperti `users` (ditambahkan kolom `user_type`).

### **Tahap 2: Implementasi Fitur Tahap 1 (Landing Page, Registrasi Multi-Role & Konten)**

* **Langkah 2.1: Slicing Front-End Publik:** Membangun *Homepage* utama ala Xometry dengan komponen Hero Section (*Hook*), Grid Katalog Kapabilitas Pabrik, Seksi *Social Proof* (Statistik), dan halaman *Profile* perusahaan.


* **Langkah 2.2: Modifikasi Form Registrasi:** Mengubah halaman bawaan Laravel Breeze agar memunculkan pilihan peran (*Perorangan, PT, Supplier*). Menambahkan validasi sisi *server* (misal: jika tipenya PT, kolom NPWP dan Nama Perusahaan wajib diisi).
* **Langkah 2.3: Modul Berita (Retention):** Membuat sistem CRUD (*Create, Read, Update, Delete*) sederhana di sisi Admin agar admin bisa memposting artikel atau info pabrik terbaru, serta halaman *News & Article* di sisi *front-end* pelanggan.


* **Langkah 2.4: Floating Chat Bubble:** Memasang widget *chat* statis di pojok kanan bawah menggunakan Tailwind CSS sebagai pintu masuk layanan bantuan pelanggan.



### **Tahap 3: Implementasi Fitur Tahap 2 (Sistem RFQ, Pricing Engine & Alur PO)**

* **Langkah 3.1: Form Pengajuan RFQ (Quotes):** Membuat halaman *Multi-step Form* di dasbor pelanggan menggunakan JavaScript/Alpine.js. Komponen meliputi area *upload* file desain (`.pdf`/`.dwg`), *dropdown* material, tipe manufaktur, dimensi ukuran, toleransi, dan kuantitas.


* **Langkah 3.2: Dashboard Review Admin:** Membangun halaman khusus admin untuk melihat berkas RFQ yang masuk, mengunduh file desain teknik, dan form untuk memasukkan kalkulasi harga (*Setup/Molding Fee* + Harga Satuan).


* **Langkah 3.3: Integrasi Penawaran PDF & Penerbitan PO:**
* Membuat logika di mana jika Admin selesai menghitung harga, status RFQ berubah menjadi `Quotation Ready` dan memicu sistem men-*generate* Surat Penawaran resmi berformat PDF menggunakan *package* DomPDF.


* Membuat form bagi pelanggan PT untuk menyetujui harga, menginput nomor PO internal kantor mereka, serta mengunggah dokumen PO legal mereka sebagai komitmen pesanan.




* **Langkah 3.4: Portal Lelang Terbalik Supplier (*Reverse RFQ*):** Membuka halaman dasbor bagi Admin untuk memposting kebutuhan material pabrik, dan halaman bagi akun Supplier untuk memasukkan penawaran harga bahan baku mereka.

### **Tahap 4: Implementasi Fitur Tahap 3 (Dashboard Tracking Produksi & Forum CS E-CRM)**

* **Langkah 4.1: Dashboard Pelacakan Pesanan (*Order Tracking*):** Membangun komponen visual garis linier progres (*stepper*) di halaman tab `Orders` pelanggan. Status ini dikendalikan langsung oleh Admin melalui tombol *update status* di panel admin (Status: *Desain Disetujui $\rightarrow$ Pembuatan Cetakan $\rightarrow$ Produksi Massal $\rightarrow$ QC $\rightarrow$ Dikirim*).


* **Langkah 4.2: Sistem Tiket Komplain Internal (Customer Services):** Membuat modul di mana pelanggan bisa mengklik tombol "Ajukan Komplain" pada pesanan tertentu yang bermasalah, menuliskan detail keluhan, dan mengunggah foto bukti cacat produksi.


* **Langkah 4.3: Pusat Obrolan Admin (CRM Control):** Membangun *dashboard* pesan terpusat untuk Admin agar bisa membalas semua tiket komplain dari pelanggan secara runut dan teratur. Semua riwayat teks percakapan disimpan ke database MySQL.



### **Tahap 5: Pengujian (Testing) & Penutupan**

* **Langkah 5.1: Blackbox Testing:** Melakukan pengujian fungsionalitas menyeluruh pada setiap tombol, form input, validasi file, proses kalkulasi harga, hingga fungsionalitas *chat* guna memastikan sistem berjalan tanpa eror dari sisi pengguna.


* **Langkah 5.2: Simulasi Skenario UAT:** Melakukan uji coba skenario riil (misal: simulasi akun PT melakukan pendaftaran $\rightarrow$ mengajukan RFQ komponen custom $\rightarrow$ admin memberikan harga $\rightarrow$ cetak PDF $\rightarrow$ order diproduksi $\rightarrow$ pelanggan mengajukan komplain barang cacat).



---

Rencana implementasi ini sudah mencakup seluruh perjalanan pembuatan aplikasi, mulai dari pondasi awal, pembuatan transaksi ala Xometry, hingga sistem pengelolaan keluhan E-CRM pasca-penjualan.

Rencana ini sudah sangat matang dan siap dijalankan. Apakah kita bisa langsung bergeser untuk merancang **Spesifikasi Data (Skema dan Kolom Tabel Database MySQL)** yang kamu butuhkan di Laravel?
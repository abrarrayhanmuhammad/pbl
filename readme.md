# 👟 KickDropShoe — Sistem Informasi Manajemen (MIS)

**KickDropShoe** adalah aplikasi web Sistem Informasi Manajemen berbasis PHP MVC dan PostgreSQL untuk mengelola operasional layanan cuci dan perawatan sepatu (*shoe laundry & care*). Aplikasi ini mencakup pencatatan transaksi multi-item, pelacakan status pengerjaan, dokumentasi foto *before-after*, pembuatan nota digital (PDF/PNG & WhatsApp), laporan keuangan, hingga *audit trail* aktivitas staf.

---

## ✨ Fitur Utama

### 1. Autentikasi & Keamanan
* **Login & Manajemen Sesi**: Autentikasi berbasis session dengan regenerasi ID sesi saat login (`session_regenerate_id`).
* **Deteksi Perangkat Baru**: Melacak perangkat login menggunakan token cookie `HttpOnly` yang di-hash dengan SHA-256 dan mencatat peringatan otomatis jika pengguna login dari perangkat baru.
* **Lupa & Reset Password**: Pengiriman tautan reset password sekali pakai (berlaku 30 menit, token ter-hash SHA-256) melalui SMTP (Brevo / PHPMailer).
* **Proteksi CSRF & XSS**: Validasi `csrf_token` pada aksi sensitif dan sanitasi output HTML di seluruh tampilan.

### 2. Hak Akses Berbasis Peran (*Role-Based Access Control*)
* **Owner (`superadmin`)**:
  * **Dashboard Analitik**: Ringkasan total pesanan bulanan, pesanan aktif, total pendapatan lunas, grafik batang pesanan & omset mingguan, serta daftar pesanan prioritas yang mendekati tenggat.
  * **Laporan Keuangan**: Filter pendapatan berdasarkan rentang tanggal, rincian nominal per metode pembayaran (Cash, QRIS, Transfer), dan *export* laporan siap cetak (PDF).
  * **Manajemen Karyawan**: Tambah, ubah, cari, dan hapus akun staf dengan proteksi transaksi database (`LOCK TABLE`) agar akun `superadmin` terakhir tidak dapat dihapus atau diturunkan perannya.
  * **Log Aktivitas Sistem**: Audit riwayat seluruh aktivitas pengguna lengkap dengan kategori, referensi, IP address, serta ringkasan browser dan sistem operasi.
* **Karyawan (`karyawan`)**:
  * **Dashboard Operasional**: Monitoring jumlah antrean pesanan aktif dan daftar pesanan mendesak (*Express* / *Prioritas*).
  * **Manajemen Pesanan**: Input pesanan baru, pembaruan detail pesanan, perubahan status pengerjaan bertahap, dokumentasi foto, dan pengiriman nota ke pelanggan.

### 3. Manajemen Pesanan & Layanan
* **Transaksi Multi-Item**: Satu kode pesanan dapat memuat beberapa barang dengan pilihan kategori layanan utama, paket (`Package`), kecepatan pengerjaan (`Express`, `Prioritas`), serta *extra treatment*.
* **Alur Status Terkontrol**: Perubahan status berurutan (`Menunggu` → `Diproses` → `Selesai` → `Diambil`) dengan pencatatan `tanggal_selesai` otomatis.
* **Dokumentasi Foto *Before & After***: Unggah foto kondisi sebelum dan sesudah pengerjaan per item barang, lengkap dengan fitur kirim tautan dokumentasi langsung ke WhatsApp pelanggan.
* **Invoice Digital**: Cetak nota transaksi / simpan PDF, unduh nota dalam format gambar **PNG** (`html2canvas`), dan kirim otomatis via WhatsApp (`wa.me`).

---

## 🛠️ Teknologi yang Digunakan

* **Backend**: PHP 8+ (Arsitektur MVC Native)
* **Database**: PostgreSQL (PDO `pgsql`)
* **Frontend**: Tailwind CSS v4, Font Awesome 6, SweetAlert2, Plus Jakarta Sans
* **Library & Integrasi**:
  * `vlucas/phpdotenv` — Manajemen variabel environment (`.env`)
  * `phpmailer/phpmailer` — Pengiriman email reset password via SMTP Brevo
  * `cloudinary/cloudinary_php` — Integrasi penyimpanan media
  * `html2canvas` — Konversi tampilan invoice menjadi gambar PNG di sisi klien

---

## 📁 Struktur Direktori

```text
abrarrayhanmuhammad-pbl/
├── app/
│   ├── config/          # Konfigurasi BASE_URL, koneksi PostgreSQL, SMTP mail, dan helper log
│   ├── controllers/     # Logika aplikasi (Auth, Dashboard, Laporan, LogAktivitas, Pegawai, dll.)
│   ├── models/          # Query & akses data PostgreSQL (Pesanan, DetailPesanan, Pegawai, dll.)
│   └── views/           # Antarmuka pengguna (akun, auth, dashboard, karyawan, laporan, pesanan, layouts)
├── database/            # File skema & migrasi SQL PostgreSQL (kickdropshoe.sql, migrasi_revisi.sql)
├── public/              # Entry point web (index.php), aset statis (CSS/JS/logo), & folder uploads/
├── routes/              # Definisi routing aplikasi (web.php)
├── .env.example         # Template konfigurasi environment
├── composer.json        # Dependensi PHP
├── package.json         # Dependensi Node.js (Tailwind CSS)
└── tailwind.config.js   # Konfigurasi tema warna & font Tailwind
```

---

## ⚙️ Prasyarat & Instalasi

### Prasyarat
* **PHP** >= 8.1 dengan ekstensi `pdo_pgsql`, `mbstring`, `openssl`, dan `intl` aktif
* **PostgreSQL** >= 14
* **Composer**
* **Node.js & npm** *(opsional, jika ingin mengompilasi ulang Tailwind CSS)*

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/abrarrayhanmuhammad/pbl.git kickdropshoe
   cd kickdropshoe
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Install dependensi frontend *(opsional)***
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan kredensial SMTP dan URL aplikasi:
   ```bash
   cp .env.example .env
   ```
   Isi variabel pada `.env`:
   ```env
   MAIL_HOST=smtp-relay.brevo.com
   MAIL_PORT=587
   MAIL_USERNAME=your_smtp_username
   MAIL_PASSWORD=your_smtp_password
   MAIL_FROM_EMAIL=your_sender_email
   MAIL_FROM_NAME="SuperAdminKickdropshoe"
   APP_URL=http://localhost:8000
   ```

5. **Setup Database PostgreSQL**
   * Buat database baru bernama `kickdropshoe` di PostgreSQL.
   * Import file SQL dari folder `database/` (`kickdropshoe.sql` / `kickdropshoe2.sql` serta `migrasi_revisi.sql` jika diperlukan).
   * Sesuaikan host, port, nama database, username, dan password di `app/config/database.php`:
     ```php
     $host = "localhost";
     $port = "5432";
     $dbname = "kickdropshoe";
     $username = "postgres";
     $password = "1234";
     ```

---

## 🚀 Menjalankan Aplikasi

Jalankan server pengembangan PHP dengan mengarahkan document root ke direktori `public/`:

```bash
php -S localhost:8000 -t public
```

Buka browser dan akses:
```text
http://localhost:8000
```

---

## 📍 Informasi Usaha

* **Nama Usaha**: KickDropShoe
* **Alamat**: Jl. Klayatan GG II No. 19, Kota Malang, Jawa Timur
* **Kontak**: 0851-7958-3250
* **Website**: [kickdropshoe.web.id](https://kickdropshoe.web.id)
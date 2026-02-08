# Perpustakaan Digital (UKK) - PHP Native

[![PHP Version](https://img.shields.io/badge/php-%3E%3D%207.4-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/mysql-%234479A1.svg?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

Perpustakaan Digital adalah aplikasi berbasis web yang dirancang untuk memudahkan manajemen peminjaman buku di perpustakaan. Proyek ini dikembangkan menggunakan **PHP Native** untuk memenuhi standar kompetensi Uji Kompetensi Keahlian (UKK).

## 🚀 Fitur Utama

### 👨‍💼 Administrator
- **Dashboard**: Ringkasan statistik (Total Buku, Anggota, Pinjaman Aktif).
- **Manajemen Buku**: CRUD buku (tambah, edit, hapus) lengkap dengan unggah sampul.
- **Manajemen Anggota**: Kelola akun pengguna, blokir/aktifkan, dan fitur reset password.
- **Manajemen Kategori**: Pengaturan kategori koleksi buku.
- **Manajemen Transaksi**: Proses persetujuan pinjaman, penolakan, dan konfirmasi pengembalian.
- **Laporan**: Cetak laporan transaksi dalam format **PDF** dan ekspor ke **Excel**.

### 👤 Pengguna (Member)
- **Katalog Buku**: Menelusuri buku yang tersedia dengan pencarian.
- **Sistem Keranjang**: Pilih beberapa buku sebelum melakukan peminjaman.
- **Peminjaman**: Melacak status buku (Menunggu, Dipinjam, Kembali).
- **Favorit**: Menyimpan buku ke dalam koleksi pribadi.
- **Rating & Ulasan**: Memberikan feedback pada buku yang telah dipinjam.

## 🛠️ Teknologi yang Digunakan
- **Bahasa Pemrograman**: PHP (Native)
- **Database**: MySQL / MariaDB
- **Frontend Framework**: Bootstrap 5
- **Library Tambahan**:
  - [SweetAlert2](https://sweetalert2.github.io/) (Notifikasi Interaktif)
  - [DataTables](https://datatables.net/) (Manajemen Tabel)
  - [DomPDF](https://github.com/dompdf/dompdf) (Generasi PDF)
  - [PhpSpreadsheet](https://github.com/PHPOffice/PhpSpreadsheet) (Ekspor Excel)

## 📦 Cara Instalasi & Penggunaan

### 1. Prasyarat
Pastikan Anda sudah menginstal **XAMPP** atau web server lokal lainnya.

### 2. Clone Repository
```bash
git clone https://github.com/username/project-repo.git
```

### 3. Persiapan Database
1. Buka `phpMyAdmin`.
2. Buat database baru dengan nama `peminjaman_buku`.
3. Import file database yang berada di lokasi: `seedDB/library.sql`.
4. (Opsional) Jalankan `seedDB/seed_buku.sql` untuk mendapatkan data buku contoh.

### 4. Konfigurasi Koneksi
Sesuaikan pengaturan database pada file `config/koneksi.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "peminjaman_buku";
```

### 5. Jalankan Proyek
Pindahkan folder proyek ke `htdocs` dan akses melalui browser:
```
http://localhost/peminjaman/ukk
```

## 📂 Struktur Proyek
- `/admin/` - Modul khusus administrator.
- `/auth/` - Fitur login, register, dan logout.
- `/assets/` - Asset statis (CSS, JS, Images).
- `/config/` - File konfigurasi database & helper.
- `/layout/` - Template header, footer, dan sidebar.
- `/user/` - Modul khusus peminjam buku.
- `/uploads/` - Lokasi penyimpanan file sampul buku.

---
**Catatan:** Proyek ini dibuat untuk tujuan edukasi dan penilaian UKK. Anda bebas untuk mengembangkannya lebih lanjut!

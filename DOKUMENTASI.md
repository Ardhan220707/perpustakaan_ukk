# Dokumentasi Proyek Perpustakaan Digital (UKK)

Dokumentasi ini berisi penjelasan mengenai struktur proyek, fitur, dan cara kerja sistem Perpustakaan Digital.

## 1. Struktur Folder

- `/admin/`: Berisi modul untuk Administrator (Anggota, Buku, Kategori, Transaksi, Laporan).
- `/auth/`: Berisi proses Login, Register, dan Logout.
- `/assets/`: Berisi file statis seperti CSS, JS, dan Gambar.
    - `/assets/js/alert.js`: Fungsi bantuan untuk menampilkan pesan SweetAlert.
- `/config/`: Berisi pengaturan koneksi database.
- `/layout/`: Berisi komponen layout yang digunakan berulang (Header, Footer, Sidebar).
- `/user/`: Berisi modul untuk Pengguna (Katalog, Keranjang, Pinjaman, Profil).
- `/uploads/`: Tempat menyimpan file sampul buku yang diunggah.

## 2. Fitur Utama

### Administrator
1.  **Dashboard**: Menampilkan ringkasan data (Total Buku, Anggota, Pinjaman).
2.  **Manajemen Anggota**: Melihat daftar anggota, memblokir/mengaktifkan akun, dan reset password.
3.  **Manajemen Buku**: Menambah, mengubah, dan menghapus data koleksi buku beserta sampulnya.
4.  **Manajemen Kategori**: Mengatur kategori buku.
5.  **Manajemen Transaksi**: Menyetujui, menolak, atau memproses pengembalian buku.
6.  **Laporan**: Melihat dan mencetak laporan transaksi dalam format PDF/Excel.

### Pengguna (User/Peminjam)
1.  **Katalog Buku**: Melihat daftar buku yang tersedia.
2.  **Keranjang**: Menampung buku yang ingin dipinjam (maksimal sesuai stok).
3.  **Peminjaman**: Melakukan checkout dan melihat status peminjaman (Menunggu, Dipinjam, Dikembalikan).
4.  **Koleksi**: Menyimpan buku favorit.
5.  **Ulasan**: Memberikan ulasan dan rating pada buku yang telah dibaca.

## 3. Sistem Alert (Pesan)

Proyek ini menggunakan **SweetAlert2** untuk memberikan feedback kepada pengguna secara lebih interaktif. Fungsi-fungsi pembantu dapat ditemukan di `assets/js/alert.js`:

-   `showSuccess(message, callback)`: Menampilkan pesan sukses selama 1.5 detik.
-   `showError(message, callback)`: Menampilkan pesan error.
-   `showConfirm(message, callback)`: Menampilkan dialog konfirmasi (Ya/Batal).
-   `showWarning(message, callback)`: Menampilkan pesan peringatan dengan tombol OK.

Contoh penggunaan di dalam PHP:
```php
echo "<script>
    showSuccess('Data berhasil disimpan', () => {
        window.location.href = 'index.php?f=admin&m=buku/select';
    });
</script>";
```

## 4. Cara Penggunaan

1.  Import database `library.sql` ke MySQL.
2.  Sesuaikan konfigurasi database di `config/database.php`.
3.  Akses proyek melalui web browser (misal: `http://localhost/ukk`).
4.  Gunakan akun Admin atau daftar sebagai Anggota baru.

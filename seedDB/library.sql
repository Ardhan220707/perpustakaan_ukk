-- Database: ukk_peminjaman_buku

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL, -- Increased length for hashing
  `alamat` text NOT NULL, -- Changed to text for longer addresses
  `role` enum('admin','user') NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '2', -- 1=Diblokir, 2=Aktif
  PRIMARY KEY (`id_user`)
);

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
);

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL AUTO_INCREMENT,
  `gambar` varchar(255) DEFAULT 'default.jpg', -- Added gambar column
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `tahun_terbit` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `deskripsi` text, -- Changed to text
  PRIMARY KEY (`id_buku`),
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`) ON DELETE CASCADE
);

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_peminjaman` datetime NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `status_peminjaman` enum('0','1','2','3','4') NOT NULL DEFAULT '1', -- Updated statuses: 0=Ditolak, 1=Menunggu, 2=Dipinjam, 3=Selesai, 4=Req Kembali
  PRIMARY KEY (`id_peminjaman`),
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
  FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE
);

CREATE TABLE `denda` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int(11) NOT NULL,
  `jumlah_denda` int(11) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `status_pembayaran` enum('belum_bayar','sudah_bayar') NOT NULL DEFAULT 'belum_bayar',
  PRIMARY KEY (`id_pembayaran`),
  FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman`(`id_peminjaman`) ON DELETE CASCADE
);

-- Default Admin (Password: admin)
INSERT INTO `users` (`username`, `email`, `password`, `alamat`, `role`) VALUES
('admin', 'admin@library.com', '$2y$10$69qQNzyRwhLIZBygfQeXd.Fp5jAPQ1ygvA9jrvPoLk2sbwnPSyJCK', 'Perpustakaan Pusat', 'admin');

-- Default Categories
INSERT INTO `kategori` (`id_kategori`, `kategori`) VALUES
(1, 'Fiksi'),
(2, 'Non-Fiksi'),
(3, 'Sains'),
(4, 'Teknologi'),
(5, 'Bisnis'),
(6, 'Kuliner'),
(7, 'Agama');

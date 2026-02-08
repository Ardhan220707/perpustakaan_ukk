-- Seeder for buku table
-- Ensure 'library.sql' has been imported first to define categories 1-7.

INSERT INTO buku (id_buku, gambar, id_kategori, judul, penulis, penerbit, tahun_terbit, stok, deskripsi) VALUES
(NULL, 'prakarya.jpg', 4, 'Prakarya dan Kewirausahaan', 'Kemendikbud', 'Kemendikbud', 2018, 50, 'Buku pelajaran Prakarya dan Kewirausahaan untuk SMA/MA/SMK/MAK Kelas X Semester 1.'),
(NULL, 'matematika.jpg', 3, 'Matematika Wajib Kelas X', 'Sukino', 'Erlangga', 2019, 45, 'Buku Matematika untuk siswa SMA/MA Kelas X kelompok wajib.'),
(NULL, 'fisika.jpg', 3, 'Fisika Dasar', 'Halliday & Resnick', 'Erlangga', 2020, 30, 'Buku pengantar fisika dasar untuk universitas dan sekolah menengah.'),
(NULL, 'biologi.jpg', 3, 'Biologi Campbell Jilid 1', 'Neil A. Campbell', 'Erlangga', 2017, 25, 'Buku referensi biologi lengkap edisi kedelapan.'),
(NULL, 'sejarah.jpg', 2, 'Sejarah Indonesia', 'Sartono Kartodirdjo', 'Gramedia', 2015, 20, 'Buku yang membahas sejarah pergerakan nasional Indonesia.'),
(NULL, 'geografi.jpg', 3, 'Geografi SMA Kelas XI', 'Wardiyatmoko', 'Erlangga', 2018, 35, 'Buku pelajaran Geografi untuk kelas XI SMA.'),
(NULL, 'novel_laskar.jpg', 1, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 15, 'Novel inspiratif tentang kehidupan anak-anak di Belitong.'),
(NULL, 'novel_bumi.jpg', 1, 'Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2014, 40, 'Novel fantasi tentang petualangan di dunia paralel.'),
(NULL, 'novel_dilan.jpg', 1, 'Dilan: Dia adalah Dilanku Tahun 1990', 'Pidi Baiq', 'Pastel Books', 2014, 50, 'Novel romantis remaja berlatar tahun 90-an di Bandung.'),
(NULL, 'koding.jpg', 4, 'Belajar Pemrograman Web', 'Budi Raharjo', 'Informatika', 2021, 25, 'Panduan lengkap belajar HTML, CSS, dan PHP untuk pemula.'),
(NULL, 'python.jpg', 4, 'Python untuk Analisis Data', 'Wes McKinney', 'O Reilly', 2019, 20, 'Buku panduan penggunaan Python dalam data science.'),
(NULL, 'jaringan.jpg', 4, 'Jaringan Komputer', 'Andrew S. Tanenbaum', 'Andi Offset', 2018, 15, 'Buku teks standar tentang jaringan komputer.'),
(NULL, 'bisnis.jpg', 5, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'Gramedia', 2016, 30, 'Buku motivasi finansial tentang pengelolaan keuangan.'),
(NULL, 'marketing.jpg', 5, 'Marketing 4.0', 'Philip Kotler', 'Gramedia', 2017, 20, 'Konsep pemasaran di era digital.'),
(NULL, 'filosofi.jpg', 2, 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 35, 'Buku pengantar filsafat Stoa untuk kehidupan sehari-hari.'),
(NULL, 'psikologi.jpg', 2, 'Psikologi Komunikasi', 'Jalaluddin Rakhmat', 'Remaja Rosdakarya', 2019, 25, 'Buku dasar tentang psikologi dalam komunikasi.'),
(NULL, 'design.jpg', 4, 'Desain Grafis Fundamental', 'Adi Kusrianto', 'Elex Media', 2020, 15, 'Prinsip dasar desain grafis untuk pemula.'),
(NULL, 'masak.jpg', 6, 'Resep Masakan Nusantara', 'Sisca Soewitomo', 'Gramedia', 2015, 30, 'Kumpulan resep masakan tradisional Indonesia.'),
(NULL, 'kesehatan.jpg', 3, 'Hidup Sehat Alami', 'Dr. Zaidul Akbar', 'Gema Insani', 2020, 40, 'Panduan pola hidup sehat berbasis bahan alami.'),
(NULL, 'agama.jpg', 7, 'Sejarah Peradaban Islam', 'Badri Yatim', 'Rajawali Pers', 2018, 20, 'Buku sejarah perkembangan peradaban Islam.'),
(NULL, 'bahasa.jpg', 2, 'Tata Bahasa Baku Bahasa Indonesia', 'Badan Bahasa', 'Balai Pustaka', 2017, 50, 'Panduan resmi tata bahasa Indonesia yang baik dan benar.'),
(NULL, 'kamus.jpg', 2, 'Kamus Besar Bahasa Indonesia', 'Badan Bahasa', 'Balai Pustaka', 2016, 10, 'Kamus lengkap bahasa Indonesia edisi kelima.'),
(NULL, 'komik.jpg', 1, 'Detektif Conan Vol 99', 'Aoyama Gosho', 'Elex Media', 2021, 60, 'Komik detektif populer dari Jepang.'),
(NULL, 'naruto.jpg', 1, 'Naruto Shippuden Vol 72', 'Masashi Kishimoto', 'Elex Media', 2015, 55, 'Volume terakhir dari seri komik Naruto.'),
(NULL, 'harry.jpg', 1, 'Harry Potter dan Batu Bertuah', 'J.K. Rowling', 'Gramedia', 2000, 25, 'Novel fantasi sihir pertama dari seri Harry Potter.');

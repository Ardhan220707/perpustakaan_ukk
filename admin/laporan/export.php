<?php
// Include database connection
require_once __DIR__ . '/../../config/koneksi.php';

$filter = $_GET['filter'] ?? 'semua';
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$where = "p.status_peminjaman = '3'";

$title = "LAPORAN_PEMINJAMAN_SELESAI";

if ($filter == 'mingguan') {
    $where .= " AND YEARWEEK(p.tanggal_peminjaman, 1) = YEARWEEK(CURDATE(), 1)";
    $title .= "_MINGGU_INI";
} elseif ($filter == 'bulanan') {
    $where .= " AND MONTH(p.tanggal_peminjaman) = '$month' AND YEAR(p.tanggal_peminjaman) = '$year'";
    $title .= "_BULAN_" . $month . "_" . $year;
} elseif ($filter == 'tahunan') {
    $where .= " AND YEAR(p.tanggal_peminjaman) = '$year'";
    $title .= "_TAHUN_" . $year;
}

$query = "SELECT p.*, u.username, b.judul, b.penulis, k.kategori 
          FROM peminjaman p
          JOIN users u ON p.id_user = u.id_user
          JOIN buku b ON p.id_buku = b.id_buku
          JOIN kategori k ON b.id_kategori = k.id_kategori
          WHERE $where
          ORDER BY p.tanggal_peminjaman DESC";
$data_laporan = getAll($query);

// Excel Headers
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=" . $title . ".xls");
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
?>

<style>
    .text-center { text-align: center; }
    .fw-bold { font-weight: bold; }
</style>

<table border="1">
    <thead>
        <tr>
            <th colspan="7" class="text-center fw-bold">LAPORAN PEMINJAMAN BUKU PERPUSTAKAAN</th>
        </tr>
        <tr>
            <th colspan="7" class="text-center">Periode: <?= strtoupper($filter) ?> <?= ($filter == 'bulanan' || $filter == 'tahunan') ? $year : '' ?></th>
        </tr>
        <tr><th></th></tr>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Peminjam</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data_laporan as $d): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['username']) ?></td>
            <td><?= htmlspecialchars($d['judul']) ?></td>
            <td><?= htmlspecialchars($d['penulis']) ?></td>
            <td><?= htmlspecialchars($d['kategori']) ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($d['tanggal_peminjaman'])) ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($d['tanggal_pengembalian'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

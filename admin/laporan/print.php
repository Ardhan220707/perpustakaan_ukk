<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helper.php';

$ids = $_GET['ids'] ?? '';
$filter = $_GET['filter'] ?? 'semua';
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$where = "p.status_peminjaman = '3'";

if (!empty($ids)) {
    $where .= " AND p.id_peminjaman IN ($ids)";
    $subtitle = "DATA TERPILIH";
} else {
    if ($filter == 'mingguan') {
        $where .= " AND YEARWEEK(p.tanggal_peminjaman, 1) = YEARWEEK(CURDATE(), 1)";
        $subtitle = "MINGGU INI";
    } elseif ($filter == 'bulanan') {
        $where .= " AND MONTH(p.tanggal_peminjaman) = '$month' AND YEAR(p.tanggal_peminjaman) = '$year'";
        $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        $subtitle = "BULAN " . strtoupper($months[(int)$month - 1]) . " " . $year;
    } elseif ($filter == 'tahunan') {
        $where .= " AND YEAR(p.tanggal_peminjaman) = '$year'";
        $subtitle = "TAHUN " . $year;
    } else {
        $subtitle = "SEMUA DATA";
    }
}

$query = "SELECT p.*, u.username, b.judul, b.penulis, k.kategori 
          FROM peminjaman p
          JOIN users u ON p.id_user = u.id_user
          JOIN buku b ON p.id_buku = b.id_buku
          JOIN kategori k ON b.id_kategori = k.id_kategori
          WHERE $where
          ORDER BY p.tanggal_peminjaman DESC";
$data_laporan = getAll($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - <?= $subtitle ?></title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .table th { background-color: #f8f9fa !important; }
        @media print {
            .no-print { display: none; }
            .card { border: none !important; box-shadow: none !important; }
            table { width: 100% !important; }
        }
    </style>
</head>
<body <?= !isset($_GET['download']) ? 'onload="window.print()"' : '' ?>>
    <div class="container mt-5" id="report-content">
        <div class="text-center mb-5">
            <h3 class="fw-bold">LAPORAN PEMINJAMAN BUKU</h3>
            <h4 class="fw-bold">PERPUSTAKAAN DIGITAL</h4>
            <p class="mb-0 text-uppercase">Periode: <?= $subtitle ?></p>
            <hr style="border: 2px solid black;">
        </div>

        <table class="table table-bordered align-middle">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data_laporan)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">Tidak ada data.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($data_laporan as $d): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($d['username']) ?></td>
                            <td><?= htmlspecialchars($d['judul']) ?></td>
                            <td><?= htmlspecialchars($d['penulis']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['kategori']) ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($d['tanggal_peminjaman'])) ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($d['tanggal_pengembalian'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
                <br><br><br>
                <p class="fw-bold">Administrator Perpustakaan</p>
            </div>
        </div>
    </div>

    <div class="no-print text-center mt-4 mb-5">
        <button id="download-btn" class="btn btn-danger px-4 mx-1">
            <i class="bi bi-file-earmark-pdf me-2"></i>Download PDF
        </button>
        <button onclick="window.print()" class="btn btn-primary px-4 mx-1">
            <i class="bi bi-printer me-2"></i>Cetak Lagi
        </button>
        <button onclick="window.close()" class="btn btn-secondary px-4 mx-1">Tutup</button>
    </div>

    <script>
        document.getElementById('download-btn').addEventListener('click', function() {
            const element = document.getElementById('report-content');
            const opt = {
                margin:       [0.5, 0.5],
                filename:     'Laporan_Peminjaman_<?= str_replace(" ", "_", $subtitle) ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        });

        <?php if (isset($_GET['download'])): ?>
        window.onload = function() {
            document.getElementById('download-btn').click();
        }
        <?php endif; ?>
    </script>
</body>
</html>

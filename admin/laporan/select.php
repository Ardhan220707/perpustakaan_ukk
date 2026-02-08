<?php 
require_once 'layout/header.php';

$filter = $_GET['filter'] ?? 'semua';
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$where = "p.status_peminjaman = '3'";

if ($filter == 'mingguan') {
    $where .= " AND YEARWEEK(p.tanggal_peminjaman, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter == 'bulanan') {
    $where .= " AND MONTH(p.tanggal_peminjaman) = '$month' AND YEAR(p.tanggal_peminjaman) = '$year'";
} elseif ($filter == 'tahunan') {
    $where .= " AND YEAR(p.tanggal_peminjaman) = '$year'";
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

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="row align-items-center mb-4">
                    <div class="col-md-6">
                        <h4 class="fw-bold m-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Peminjaman</h4>
                        <p class="text-muted small mb-0">Laporan buku yang telah selesai dipinjam.</p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end flex-wrap">
                        <button id="btn-print-selected" class="btn btn-outline-primary rounded-pill px-4 d-none">
                            <i class="bi bi-printer me-1"></i> Cetak Terpilih (<span id="count-selected">0</span>)
                        </button>
                        <a href="index.php?f=admin&m=laporan/print&filter=<?= $filter ?>&month=<?= $month ?>&year=<?= $year ?>" target="_blank" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </a>
                        <a href="index.php?f=admin&m=laporan/print&download=1&filter=<?= $filter ?>&month=<?= $month ?>&year=<?= $year ?>" target="_blank" class="btn btn-danger rounded-pill px-4">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor ke PDF
                        </a>
                        <a href="index.php?f=admin&m=laporan/export&filter=<?= $filter ?>&month=<?= $month ?>&year=<?= $year ?>" class="btn btn-success rounded-pill px-4">
                            <i class="bi bi-file-earmark-excel me-1"></i> Ekspor ke Excel
                        </a>
                    </div>
                </div>

                <!-- Filter Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
                    <div class="card-body">
                        <form action="" method="GET" class="row g-3 align-items-end">
                            <input type="hidden" name="f" value="admin">
                            <input type="hidden" name="m" value="laporan/select">
                            
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">Jenis Laporan</label>
                                <select name="filter" class="form-select border-0 shadow-sm" onchange="this.form.submit()">
                                    <option value="semua" <?= $filter == 'semua' ? 'selected' : '' ?>>Semua Data</option>
                                    <option value="mingguan" <?= $filter == 'mingguan' ? 'selected' : '' ?>>Minggu Ini</option>
                                    <option value="bulanan" <?= $filter == 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                                    <option value="tahunan" <?= $filter == 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
                                </select>
                            </div>

                            <?php if ($filter == 'bulanan'): ?>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">Pilih Bulan</label>
                                <select name="month" class="form-select border-0 shadow-sm">
                                    <?php 
                                    $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                                    foreach ($months as $idx => $m_name): 
                                        $m_val = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
                                    ?>
                                        <option value="<?= $m_val ?>" <?= $month == $m_val ? 'selected' : '' ?>><?= $m_name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>

                            <?php if ($filter == 'bulanan' || $filter == 'tahunan'): ?>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">Pilih Tahun</label>
                                <select name="year" class="form-select border-0 shadow-sm">
                                    <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                        <option value="<?= $i ?>" <?= $year == $i ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <?php endif; ?>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-filter me-1"></i> Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="table-laporan">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3 border-0 text-center">
                                            <input type="checkbox" class="form-check-input" id="check-all">
                                        </th>
                                        <th class="py-3 border-0">No</th>
                                        <th class="py-3 border-0">Peminjam</th>
                                        <th class="py-3 border-0">Buku</th>
                                        <th class="py-3 border-0">Kategori</th>
                                        <th class="py-3 border-0 text-center">Tgl Pinjam</th>
                                        <th class="py-3 border-0 text-center">Tgl Selesai</th>
                                        <th class="pe-4 py-3 border-0 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($data_laporan as $d): ?>
                                    <tr>
                                        <td class="ps-4 text-center">
                                            <input type="checkbox" class="form-check-input check-item" value="<?= $d['id_peminjaman'] ?>">
                                        </td>
                                        <td class="fw-bold text-secondary"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($d['username']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-medium text-dark"><?= htmlspecialchars($d['judul']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($d['penulis']) ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-primary border"><?= htmlspecialchars($d['kategori']) ?></span></td>
                                        <td class="text-center small"><?= date('d/m/Y', strtotime($d['tanggal_peminjaman'])) ?></td>
                                        <td class="text-center small"><?= date('d/m/Y', strtotime($d['tanggal_pengembalian'])) ?></td>
                                        <td class="pe-4 text-center">
                                            <span class="badge bg-soft-success text-success border border-success border-opacity-10 rounded-pill px-3">Selesai</span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<script>
$(document).ready(function() {
    const table = $('#table-laporan').DataTable({
        "order": [],
        "language": {
            "search": "Cari Laporan:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ laporan",
            "zeroRecords": "Tidak ada data peminjaman yang cocok dengan filter ini",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "paginate": {
                "next": "<i class='bi bi-chevron-right'></i>",
                "previous": "<i class='bi bi-chevron-left'></i>"
            }
        }
    });

    // Check All functionality
    $('#check-all').on('click', function() {
        $('.check-item').prop('checked', this.checked);
        updatePrintButton();
    });

    // Individual Checkbox change
    $(document).on('change', '.check-item', function() {
        if ($('.check-item:checked').length === $('.check-item').length) {
            $('#check-all').prop('checked', true);
        } else {
            $('#check-all').prop('checked', false);
        }
        updatePrintButton();
    });

    function updatePrintButton() {
        const selectedCount = $('.check-item:checked').length;
        if (selectedCount > 0) {
            $('#btn-print-selected').removeClass('d-none');
            $('#count-selected').text(selectedCount);
        } else {
            $('#btn-print-selected').addClass('d-none');
        }
    }

    // Print Selected Trigger
    $('#btn-print-selected').on('click', function() {
        const selectedIds = [];
        $('.check-item:checked').each(function() {
            selectedIds.push($(this).val());
        });
        
        if (selectedIds.length > 0) {
            const idsParam = selectedIds.join(',');
            window.open('index.php?f=admin&m=laporan/print&ids=' + idsParam, '_blank');
        }
    });
});
</script>

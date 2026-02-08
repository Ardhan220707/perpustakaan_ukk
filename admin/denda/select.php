<?php 
require_once 'layout/header.php';

$denda = getAll("SELECT d.*, p.tanggal_peminjaman, p.tanggal_pengembalian, u.username, b.judul 
                FROM denda d
                JOIN peminjaman p ON d.id_peminjaman = p.id_peminjaman
                JOIN users u ON p.id_user = u.id_user
                JOIN buku b ON p.id_buku = b.id_buku
                ORDER BY d.status_pembayaran ASC, d.id_pembayaran DESC");
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="row align-items-center mb-4">
                    <div class="col-md-6">
                        <h4 class="fw-bold m-0"><i class="bi bi-wallet2 me-2"></i>Kelola Denda</h4>
                        <p class="text-muted small mb-0">Pantau dan proses pembayaran denda keterlambatan murid.</p>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="table-denda">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3 border-0">Murid</th>
                                        <th class="py-3 border-0">Buku & Periode</th>
                                        <th class="py-3 border-0">Status</th>
                                        <th class="py-3 border-0">Jumlah Denda</th>
                                        <th class="pe-4 py-3 border-0 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($denda)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-check2-circle fs-1 d-block mb-3 opacity-25"></i>
                                                Belum ada data denda yang tercatat.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($denda as $d): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-soft-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width:35px; height:35px;">
                                                        <i class="bi bi-person small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark"><?= htmlspecialchars($d['username']) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small fw-bold text-dark text-truncate" style="max-width: 200px;"><?= htmlspecialchars($d['judul']) ?></div>
                                                <div class="x-small text-muted" style="font-size: 0.7rem;">
                                                    Batas: <?= date('d/m/Y', strtotime($d['tanggal_pengembalian'])) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($d['status_pembayaran'] == 'belum_bayar'): ?>
                                                    <span class="badge bg-soft-danger text-danger border border-danger border-opacity-10 rounded-pill px-3">Belum Bayar</span>
                                                <?php else: ?>
                                                    <span class="badge bg-soft-success text-success border border-success border-opacity-10 rounded-pill px-3">Sudah Lunas</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">Rp <?= number_format($d['jumlah_denda'], 0, ',', '.') ?></div>
                                                <?php if($d['tanggal_bayar']): ?>
                                                    <small class="text-muted" style="font-size: 0.65rem;">Dibayar: <?= date('d/m/Y', strtotime($d['tanggal_bayar'])) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-4 text-center">
                                                <?php if($d['status_pembayaran'] == 'belum_bayar'): ?>
                                                    <a href="index.php?f=admin&m=denda/update&id=<?= $d['id_pembayaran'] ?>" class="btn btn-primary btn-sm rounded-pill px-3 confirm-action" data-pesan="Konfirmasi pembayaran lunas denda ini?">
                                                        <i class="bi bi-cash-stack me-1"></i> Bayar
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-light btn-sm rounded-pill px-3 border disabled" style="font-size: 0.75rem;">
                                                        <i class="bi bi-check-lg me-1"></i> Selesai
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    if ($('#table-denda tbody tr').length > 1 || !$('#table-denda tbody tr td').hasClass('text-center py-5')) {
        $('#table-denda').DataTable({
            "order": [[2, "asc"]], // Order by status (Belum Bayar first)
            "language": {
                "search": "Cari Denda:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ denda",
                "paginate": {
                    "next": "<i class='bi bi-chevron-right'></i>",
                    "previous": "<i class='bi bi-chevron-left'></i>"
                }
            }
        });
    }
});
</script>

<?php require_once 'layout/footer.php'; ?>

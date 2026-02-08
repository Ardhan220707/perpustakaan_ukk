<?php 
require_once 'layout/header.php'; 

// Total Buku
$total_buku_data = getAll("SELECT id_buku FROM buku");
$total_buku = count($total_buku_data);

// Buku yang Sedang Dipinjam (Status '2')
$sedang_dipinjam_data = getAll("SELECT id_peminjaman FROM peminjaman WHERE status_peminjaman = '2'");
$sedang_dipinjam = count($sedang_dipinjam_data);

// Anggota
$total_anggota_data = getAll("SELECT id_user FROM users WHERE role = 'user'");
$total_anggota = count($total_anggota_data);

//Total Denda
$query_denda = mysqli_query($conn, "SELECT SUM(jumlah_denda) as total FROM denda WHERE status_pembayaran = 'belum_bayar'");
$data_denda = mysqli_fetch_assoc($query_denda);
$total_denda = $data_denda['total'] ? $data_denda['total'] : 0;

// Peminjaman Terakhir (Grouped per Session)
$peminjaman_terbaru = getAll("SELECT 
                                p.tanggal_peminjaman, 
                                p.status_peminjaman,
                                u.username,
                                GROUP_CONCAT(b.judul SEPARATOR ', ') as daftar_buku,
                                GROUP_CONCAT(p.id_peminjaman) as ids
                              FROM peminjaman p
                              JOIN users u ON p.id_user = u.id_user
                              JOIN buku b ON p.id_buku = b.id_buku
                              GROUP BY p.id_user, p.tanggal_peminjaman, p.status_peminjaman
                              ORDER BY p.tanggal_peminjaman DESC LIMIT 5");
?>
<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">Dashboard Overview</h3>
                    <span class="text-muted small"><?= date('l, d F Y') ?></span>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-sm border-0 h-100 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1 small fw-medium">Total Koleksi</p>
                                        <h4 class="fw-bold mb-0 text-dark"><?= number_format($total_buku) ?></h4>
                                    </div>
                                    <div class="icon-shape bg-soft-primary">
                                        <i class="bi bi-book"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-sm border-0 h-100 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1 small fw-medium">Sedang Dipinjam</p>
                                        <h4 class="fw-bold mb-0 text-dark"><?= number_format($sedang_dipinjam) ?></h4>
                                    </div>
                                    <div class="icon-shape bg-soft-warning">
                                        <i class="bi bi-journal-arrow-up"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-sm border-0 h-100 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1 small fw-medium">Total Anggota</p>
                                        <h4 class="fw-bold mb-0 text-dark"><?= number_format($total_anggota) ?></h4>
                                    </div>
                                    <div class="icon-shape bg-soft-success">
                                        <i class="bi bi-people"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-sm border-0 h-100 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1 small fw-medium">Tunggakan Denda</p>
                                        <h4 class="fw-bold mb-0 text-dark">Rp <?= number_format($total_denda, 0, ',', '.') ?></h4>
                                    </div>
                                    <div class="icon-shape bg-soft-danger">
                                        <i class="bi bi-wallet2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-0 rounded-top-4 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-dark">Aktivitas Peminjaman Terakhir</h6>
                        <a href="index.php?f=admin&m=transaksi/select" class="btn btn-sm btn-light text-primary fw-medium rounded-pill px-3">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3 border-0">Peminjam</th>
                                        <th class="py-3 border-0">Buku</th>
                                        <th class="py-3 border-0">Tgl Pinjam</th>
                                        <th class="pe-4 py-3 border-0 text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($peminjaman_terbaru)): ?>
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas peminjaman.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($peminjaman_terbaru as $p): 
                                            $book_count = count(explode(',', $p['ids']));
                                        ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-soft-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width:30px; height:30px; font-size:0.8rem">
                                                        <?= strtoupper(substr($p['username'], 0, 1)) ?>
                                                    </div>
                                                    <span class="fw-medium"><?= $p['username'] ?></span>
                                                </div>
                                            </td>
                                            <td class="text-secondary">
                                                <div class="text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($p['daftar_buku']) ?>">
                                                    <?= $p['daftar_buku'] ?>
                                                </div>
                                                <?php if($book_count > 1): ?>
                                                    <small class="badge bg-light text-muted border rounded-pill" style="font-size: 0.6rem;">+<?= $book_count-1 ?> Buku Lainnya</small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-secondary small"><?= date('d M Y', strtotime($p['tanggal_peminjaman'])) ?></td>
                                            <td class="pe-4 text-end">
                                                <?php if($p['status_peminjaman'] == '1'): ?>
                                                    <span class="badge bg-soft-secondary text-secondary border rounded-pill px-3">Menunggu</span>
                                                <?php elseif($p['status_peminjaman'] == '2'): ?>
                                                    <span class="badge bg-soft-primary text-primary border rounded-pill px-3">Dipinjam</span>
                                                <?php elseif($p['status_peminjaman'] == '3'): ?>
                                                    <span class="badge bg-soft-success text-success border rounded-pill px-3">Selesai</span>
                                                <?php elseif($p['status_peminjaman'] == '4'): ?>
                                                    <span class="badge bg-soft-warning text-warning border rounded-pill px-3">Req Kembali</span>
                                                <?php elseif($p['status_peminjaman'] == '0'): ?>
                                                    <span class="badge bg-soft-danger text-danger border rounded-pill px-3">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-muted border rounded-pill px-3">Lainnya</span>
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

<?php require_once 'layout/footer.php'; ?>
<?php require_once 'layout/header.php' ?>
<?php

// Ambil hanya 4 buku
$buku = getAll("SELECT * FROM buku 
JOIN kategori ON buku.id_kategori = kategori.id_kategori 
ORDER BY buku.id_buku DESC LIMIT 4");

$id_user = $_SESSION['user']['id_user'];
// Hitung statistik user
$stats_dipinjam = getOne("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status_peminjaman = '2'")['total'];
$stats_menunggu = getOne("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status_peminjaman = '1'")['total'];
$stats_selesai = getOne("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status_peminjaman = '3'")['total'];
?>

<?php require_once 'layout/navbar-user.php'; ?>

<div class="container-fluid py-3 mb-5 mt-md-4" style="background: #f8f9fa; min-vh-100;">
    <div class="row g-4 justify-content-center">
        
        <div class="col-12 col-md-4 col-lg-3">
            <div class="row g-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-soft-primary p-2 rounded-circle me-3" style="background: #e3f2fd;">
                                <i class="bi bi-person-circle fs-4 text-primary"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Halo,</p>
                                <h6 class="fw-bold mb-0 text-truncate"><?= $_SESSION['user']['username'] ?>! 👋</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-0 opacity-75 small text-uppercase" style="letter-spacing: 1px;">Dipinjam</p>
                                <h5 class="fw-bold mb-0"><?= $stats_dipinjam ?> <span class="small fw-normal">Buku</span></h5>
                            </div>
                            <i class="bi bi-book-half opacity-50 fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning text-dark">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-0 opacity-75 small text-uppercase" style="letter-spacing: 1px;">Menunggu</p>
                                <h5 class="fw-bold mb-0"><?= $stats_menunggu ?></h5>
                            </div>
                            <i class="bi bi-hourglass-split opacity-50 fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-success text-white">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-0 opacity-75 small text-uppercase" style="letter-spacing: 1px;">Selesai</p>
                                <h5 class="fw-bold mb-0"><?= $stats_selesai ?></h5>
                            </div>
                            <i class="bi bi-check2-circle opacity-50 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-8 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold mb-0">Eksplorasi Buku</h6>
                        <small class="text-muted">Koleksi terbaru minggu ini</small>
                    </div>
                    <a href="index.php?f=user&m=katalog" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>

                <div class="row g-3">
                    <?php if (empty($buku)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-journal-x fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada koleksi buku.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($buku as $data): ?>
                        <div class="col-12 col-lg-6">
                            <div class="card border-light shadow-none rounded-4 p-2 h-100 hover-card border">
                                <div class="row g-0 align-items-center">
                                    <div class="col-3 col-md-4">
                                        <img src="uploads/<?= $data['gambar'] ?>" class="img-fluid rounded-3 shadow-sm" alt="cover" style="aspect-ratio: 2/3; object-fit: cover; width: 100%;">
                                    </div>
                                    <div class="col-9 col-md-8 ps-3">
                                        <p class="text-primary mb-0 small fw-bold text-uppercase" style="font-size: 0.65rem;"><?= $data['kategori']; ?></p>
                                        <h6 class="fw-bold mb-1 text-dark text-truncate-2" style="font-size: 0.85rem; line-height: 1.4;"><?= $data['judul'] ?></h6>
                                        <p class="text-muted mb-2 small" style="font-size: 0.75rem;">Oleh: <?= $data['penulis'] ?></p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-soft-success text-success fw-normal" style="background:#e8f5e9; font-size: 0.65rem;">Sisa: <?= $data['stok'] ?></span>
                                            <a href="index.php?f=user&m=katalog&q=<?= urlencode($data['judul']) ?>" class="btn btn-primary btn-sm rounded-pill px-3 py-1" style="font-size: 0.7rem;">Pinjam</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-4 text-center border-top pt-3">
                    <a href="index.php?f=user&m=katalog" class="text-decoration-none small fw-bold text-primary">
                        <i class="bi bi-arrow-right-circle me-1"></i> Buka Katalog Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php' ?>
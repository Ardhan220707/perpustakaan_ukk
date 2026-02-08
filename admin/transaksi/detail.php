<?php 
if (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?f=admin&m=transaksi/select';</script>";
    exit;
}

$ids_str = $_GET['id'];
$ids = explode(',', $ids_str);
$first_id = $ids[0];

// Get summary info from the first record
$query_summary = "SELECT p.*, u.username, u.email, u.alamat 
                  FROM peminjaman p 
                  JOIN users u ON p.id_user = u.id_user 
                  WHERE p.id_peminjaman = '$first_id'";
$summary = getOne($query_summary);

if (!$summary) {
    echo "<script>window.location.href = 'index.php?f=admin&m=transaksi/select';</script>";
    exit;
}

// Get all books in this batch
$query_books = "SELECT p.*, b.judul, b.gambar, b.penulis, b.penerbit, k.kategori
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                JOIN kategori k ON b.id_kategori = k.id_kategori
                WHERE p.id_peminjaman IN ($ids_str)";
$books = getAll($query_books);

require_once "layout/header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4">
            <main class="main-card">
       <div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h4 class="fw-bold m-0"><i class="bi bi-info-circle me-2"></i>Detail Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php?f=admin&m=dashboard/index">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php?f=admin&m=transaksi/select">Transaksi</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="index.php?f=admin&m=transaksi/select" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- User Info Card -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="fw-bold mb-0">Informasi Peminjam</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="bg-soft-primary icon-shape mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($summary['username']) ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($summary['email']) ?></small>
                </div>
                
                <hr class="opacity-10">
                
                <div class="mb-3">
                    <label class="small text-muted d-block mb-1">Alamat</label>
                    <p class="small fw-medium text-dark mb-0"><?= nl2br(htmlspecialchars($summary['alamat'])) ?></p>
                </div>
                
                <div class="row g-3">
                    <div class="col-6">
                        <label class="small text-muted d-block mb-1">Tgl Pinjam</label>
                        <p class="small fw-bold text-dark mb-0"><?= date('d/m/Y', strtotime($summary['tanggal_peminjaman'])) ?></p>
                    </div>
                    <div class="col-6">
                        <label class="small text-muted d-block mb-1">Batas Kembali</label>
                        <p class="small fw-bold <?= time() > strtotime($summary['tanggal_pengembalian']) ? 'text-danger' : 'text-primary' ?> mb-0">
                            <?= date('d/m/Y', strtotime($summary['tanggal_pengembalian'])) ?>
                            <?= time() > strtotime($summary['tanggal_pengembalian']) ? '<br><small class="badge bg-danger">TELAT</small>' : '' ?>
                        </p>
                    </div>
                </div>

                <div class="mt-4">
                     <?php if ($summary['status_peminjaman'] == '1'): ?>
                        <div class="alert alert-soft-secondary border-0 small d-flex align-items-center rounded-3">
                            <i class="bi bi-hourglass-split me-2 fs-5"></i>
                            <span>Menunggu persetujuan admin untuk paket ini.</span>
                        </div>
                    <?php elseif ($summary['status_peminjaman'] == '4'): ?>
                        <div class="alert alert-soft-warning border-0 small d-flex align-items-center rounded-3">
                            <i class="bi bi-info-circle me-2 fs-5"></i>
                            <span>User telah mengajukan pengembalian.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-white border-0 p-3 pt-0">
                <div class="d-grid gap-2">
                    <?php if ($summary['status_peminjaman'] == '1'): ?>
                        <a href="index.php?f=admin&m=transaksi/update&act=approve&id=<?= $ids_str ?>" class="btn btn-success rounded-pill confirm-action" data-pesan="Setujui seluruh paket peminjaman ini?">
                            <i class="bi bi-check2-circle me-1"></i> Setujui Paket
                        </a>
                        <a href="index.php?f=admin&m=transaksi/update&act=reject&id=<?= $ids_str ?>" class="btn btn-outline-danger rounded-pill confirm-action" data-pesan="Tolak seluruh paket peminjaman ini?">
                            <i class="bi bi-x-circle me-1"></i> Tolak Paket
                        </a>
                    <?php elseif ($summary['status_peminjaman'] == '4'): ?>
                        <a href="index.php?f=admin&m=transaksi/update&act=return&id=<?= $ids_str ?>" class="btn btn-warning rounded-pill confirm-action text-dark" data-pesan="Konfirmasi pengembalian seluruh buku ini?">
                            <i class="bi bi-box-arrow-in-down me-1"></i> Terima Pengembalian
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Table Column -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Daftar Buku dalam Paket</h6>
                <span class="badge bg-soft-primary px-3 py-2 rounded-pill"><?= count($books) ?> Buku</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 border-0 small fw-bold text-muted">DETAIL BUKU</th>
                                <th class="border-0 small fw-bold text-muted">KATEGORI</th>
                                <th class="border-0 small fw-bold text-muted text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $b): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="preview-img-container me-3 shadow-sm rounded-2 overflow-hidden" style="width: 50px; height: 70px;">
                                            <img src="uploads/<?= $b['gambar'] ?>" class="w-100 h-100 object-fit-cover">
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0"><?= htmlspecialchars($b['judul']) ?></div>
                                            <small class="text-muted d-block"><?= htmlspecialchars($b['penulis']) ?></small>
                                            <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($b['penerbit']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border px-2 py-1"><?= htmlspecialchars($b['kategori']) ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($b['status_peminjaman'] == '1'): ?>
                                        <span class="text-secondary small fw-bold"><i class="bi bi-hourglass me-1"></i>Menunggu</span>
                                    <?php elseif ($b['status_peminjaman'] == '2'): ?>
                                        <?php if (time() > strtotime($b['tanggal_pengembalian'])): ?>
                                            <span class="text-danger small fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Jatuh Tempo</span>
                                        <?php else: ?>
                                            <span class="text-primary small fw-bold"><i class="bi bi-journal-check me-1"></i>Dipinjam</span>
                                        <?php endif; ?>
                                    <?php elseif ($b['status_peminjaman'] == '3'): ?>
                                        <span class="text-success small fw-bold"><i class="bi bi-check-all me-1"></i>Selesai</span>
                                    <?php elseif ($b['status_peminjaman'] == '4'): ?>
                                        <span class="text-warning small fw-bold"><i class="bi bi-arrow-return-left me-1"></i>Req Kembali</span>
                                    <?php elseif ($b['status_peminjaman'] == '0'): ?>
                                        <span class="text-danger small fw-bold"><i class="bi bi-x-circle me-1"></i>Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
            </main>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>

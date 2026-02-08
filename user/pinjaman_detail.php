<?php 
require_once 'layout/header.php';
require_once 'layout/navbar-user.php';

if (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?f=user&m=pinjaman';</script>";
    exit;
}

$id_user = $_SESSION['user']['id_user'];
$ids_str = $_GET['id'];
$ids = explode(',', $ids_str);
$first_id = $ids[0];

// Get summary info
$query_summary = "SELECT p.*, u.username 
                  FROM peminjaman p 
                  JOIN users u ON p.id_user = u.id_user 
                  WHERE p.id_peminjaman = '$first_id' AND p.id_user = '$id_user'";
$summary = getOne($query_summary);

if (!$summary) {
    echo "<script>window.location.href = 'index.php?f=user&m=pinjaman';</script>";
    exit;
}

// Get all books in this session
$query_books = "SELECT p.*, b.judul, b.gambar, b.penulis, b.penerbit, k.kategori
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                JOIN kategori k ON b.id_kategori = k.id_kategori
                WHERE p.id_peminjaman IN ($ids_str) AND p.id_user = '$id_user'";
$books = getAll($query_books);
?>

<div class="container py-4 mb-5" style="max-width: 800px;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <div>
            <a href="index.php?f=user&m=pinjaman" class="text-decoration-none small fw-bold text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <h5 class="fw-bold m-0 mt-2 text-dark">Detail Pinjaman</h5>
        </div>
        <div class="text-end">
            <?php if ($summary['status_peminjaman'] == '1'): ?>
                <span class="badge bg-soft-primary px-3 py-2 rounded-pill small">Menunggu Persetujuan</span>
            <?php elseif ($summary['status_peminjaman'] == '2'): ?>
                <span class="badge bg-soft-warning px-3 py-2 rounded-pill small text-dark">Sedang Dipinjam</span>
            <?php elseif ($summary['status_peminjaman'] == '3'): ?>
                <span class="badge bg-soft-success px-3 py-2 rounded-pill small">Selesai Dikembalikan</span>
            <?php elseif ($summary['status_peminjaman'] == '4'): ?>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill small">Menunggu Konfirmasi</span>
            <?php elseif ($summary['status_peminjaman'] == '0'): ?>
                <span class="badge bg-soft-danger px-3 py-2 rounded-pill small">Permintaan Ditolak</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-4 bg-light bg-opacity-50">
            <div class="row g-3">
                <div class="col-6">
                    <label class="small text-muted d-block mb-1">Tanggal Pinjam</label>
                    <div class="fw-bold text-dark"><?= date('d F Y', strtotime($summary['tanggal_peminjaman'])) ?></div>
                </div>
                <div class="col-6">
                    <label class="small text-muted d-block mb-1">Batas Pengembalian</label>
                    <div class="fw-bold text-danger"><?= date('d F Y', strtotime($summary['tanggal_pengembalian'])) ?></div>
                </div>
            </div>
            
            <?php if ($summary['status_peminjaman'] == '2'): ?>
                <hr class="my-3 opacity-10">
                <div class="d-grid">
                    <a href="index.php?f=user&m=pinjaman&act=ajukan_kembali&id=<?= $ids_str ?>" class="btn btn-primary rounded-pill fw-bold confirm-return" data-pesan="Ajukan pengembalian untuk seluruh buku dalam paket ini?">
                        <i class="bi bi-arrow-return-left me-1"></i> Ajukan Pengembalian Paket
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <h6 class="fw-bold mb-3 px-2">Daftar Buku (<?= count($books) ?>)</h6>
    
    <!-- Books List -->
    <?php foreach ($books as $b): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="card-body p-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0" style="width: 70px; height: 100px;">
                    <img src="uploads/<?= $b['gambar'] ?>" class="w-100 h-100 object-fit-cover rounded-3 shadow-sm">
                </div>
                <div class="flex-grow-1 ms-3 overflow-hidden">
                    <span class="badge bg-light text-muted border mb-1" style="font-size: 0.65rem;"><?= htmlspecialchars($b['kategori']) ?></span>
                    <h6 class="fw-bold text-dark text-truncate mb-1"><?= htmlspecialchars($b['judul']) ?></h6>
                    <div class="small text-muted mb-0"><?= htmlspecialchars($b['penulis']) ?></div>
                    <div class="small text-muted opacity-75"><?= htmlspecialchars($b['penerbit']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

</div>

<?php require_once 'layout/footer.php'; ?>

<script>
    $('.confirm-return').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const pesan = $(this).data('pesan');

        showConfirm(pesan, () => {
            window.location.href = href;
        });
    });
</script>

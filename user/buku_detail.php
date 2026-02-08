<?php 
require_once 'layout/header.php';
require_once 'layout/navbar-user.php';

if (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?f=user&m=katalog';</script>";
    exit;
}

$id_buku = $_GET['id'];

// Initial SweetAlert variable
$swal_script = "";

// Logic Add to Cart (Same as katalog.php)
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_SESSION['keranjang'][$id_buku])) {
        $swal_script = "
        <script>
            $(function() {
                showError('Buku ini sudah ada di keranjang. Anda tidak boleh meminjam judul yang sama lebih dari satu!');
            });
        </script>";
    } else {
        $_SESSION['keranjang'][$id_buku] = 1;
        $swal_script = "
        <script>
            $(function() {
                showSuccess('Buku ditambahkan ke keranjang!');
            });
        </script>";
    }
}

// Get Book Details
$data = getOne("SELECT * FROM buku 
                JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                WHERE id_buku = '$id_buku'");

if (!$data) {
    echo "<script>window.location.href = 'index.php?f=user&m=katalog';</script>";
    exit;
}
?>

<div class="container py-4 mb-5" style="max-width: 900px;">
    <!-- Header/Back Navigation -->
    <div class="mb-4">
        <a href="index.php?f=user&m=katalog" class="text-decoration-none small fw-bold text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row g-4">
        <!-- Book Cover Column -->
        <div class="col-md-5 col-lg-4 text-center">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <img src="uploads/<?= $data['gambar'] ?>" class="w-100 img-fluid" alt="cover" style="aspect-ratio: 2/3; object-fit: cover;">
            </div>
            
            <div class="d-grid gap-2 mt-4">
                <?php if($data['stok'] > 0): ?>
                    <form method="POST">
                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg rounded-pill w-100 fw-bold">
                            <i class="bi bi-cart-plus me-2"></i>Pinjam Buku Ini
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg rounded-pill w-100 disabled fw-bold">
                        Stok Habis
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Book Info Column -->
        <div class="col-md-7 col-lg-8">
            <div class="ps-md-3">
                <span class="badge bg-soft-primary px-3 py-2 rounded-pill mb-3"><?= htmlspecialchars($data['kategori']) ?></span>
                <h2 class="fw-bold text-dark mb-2"><?= htmlspecialchars($data['judul']) ?></h2>
                <h5 class="text-muted mb-4"><i class="bi bi-pen me-2 small"></i><?= htmlspecialchars($data['penulis']) ?></h5>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-4 text-center h-100 shadow-sm">
                            <small class="text-muted d-block mb-1">Penerbit</small>
                            <span class="fw-bold text-dark small"><?= htmlspecialchars($data['penerbit']) ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-4 text-center h-100 shadow-sm">
                            <small class="text-muted d-block mb-1">Tahun Terbit</small>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($data['tahun_terbit']) ?></span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-light rounded-4 text-center h-100 shadow-sm">
                            <small class="text-muted d-block mb-1">Stok Tersedia</small>
                            <span class="fw-bold <?= $data['stok'] > 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $data['stok'] ?> Buku
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Deskripsi / Ringkasan</h6>
                        <p class="text-secondary lh-lg mb-0" style="text-align: justify;">
                            <?= !empty($data['deskripsi']) ? nl2br(htmlspecialchars($data['deskripsi'])) : '<i class="text-muted small">Tidak ada deskripsi tersedia untuk buku ini.</i>' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Cart Button (Copy from katalog.php) -->
<?php if(!empty($_SESSION['keranjang'])): ?>
    <a href="index.php?f=user&m=keranjang" class="btn btn-success position-fixed bottom-0 end-0 m-4 rounded-circle shadow-lg p-3 d-flex align-items-center justification-content-center" style="z-index: 1050; width: 60px; height: 60px;">
        <i class="bi bi-cart-fill fs-4 text-white m-auto"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
            <?= array_sum($_SESSION['keranjang']) ?>
        </span>
    </a>
<?php endif; ?>

<?php 
require_once 'layout/footer.php';
echo $swal_script;
?>

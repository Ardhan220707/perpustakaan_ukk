<?php
require_once 'layout/header.php';
require_once 'layout/navbar-user.php';

// Handle Checkout
$alert_type = '';
$alert_msg = '';
$alert_title = '';

if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['keranjang'])) {
        
        $tgl_kembali_input = $_POST['tanggal_pengembalian'];
        
        // Server-side Validation for Date
        $today = date('Y-m-d');
        $max_date = date('Y-m-d', strtotime('+7 days'));

        if ($tgl_kembali_input < $today || $tgl_kembali_input > $max_date) {
             $alert_type = 'error_date';
             $alert_msg = 'Tanggal pengembalian harus antara hari ini dan 7 hari ke depan!';
        } else {
            $success_count = 0;
            $db = $conn; // using $conn from koneksi.php
            $tgl_pinjam = date('Y-m-d H:i:s'); // Defined once for batch grouping

            foreach ($_SESSION['keranjang'] as $id_buku => $qty) {
                // Check current stock first
                $q_stock = mysqli_query($db, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
                $d_stock = mysqli_fetch_assoc($q_stock);
                
                if ($d_stock['stok'] >= $qty) {
                    for ($i = 0; $i < $qty; $i++) {
                        // Use uniform timestamp for all books in this session
                        $tgl_kembali = $tgl_kembali_input; 
                        $id_user = $_SESSION['user']['id_user'];
                        
                        // Status '1' = Menunggu Persetujuan
                        $query_insert = "INSERT INTO peminjaman (id_user, id_buku, tanggal_peminjaman, tanggal_pengembalian, status_peminjaman) 
                                         VALUES ('$id_user', '$id_buku', '$tgl_pinjam', '$tgl_kembali', '1')";
                        
                        if (mysqli_query($db, $query_insert)) {
                            // Decrease Stock is now handled by Trigger 'decrease_stock'
                            $success_count++;
                        }
                    }
                } else {
                     $alert_type = 'error_stock';
                     $alert_msg = 'Stok buku tidak mencukupi!';
                }
            }

            if ($success_count > 0) {
                unset($_SESSION['keranjang']);
                $alert_type = 'success_checkout';
                $alert_msg = 'Peminjaman sedang menunggu persetujuan admin.';
            }
        }
    }
}

// Handle Remove Item
if (isset($_GET['act']) && $_GET['act'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    unset($_SESSION['keranjang'][$id]);
    echo "<script>window.location.href = 'index.php?f=user&m=keranjang';</script>";
    exit;
}
?>

<div class="container py-4 mb-5" style="max-width: 800px;">
    <h4 class="fw-bold mb-4">Keranjang Peminjaman</h4>

    <?php if (empty($_SESSION['keranjang'])): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted opacity-25"></i>
            <p class="text-muted mt-3">Keranjangmu masih kosong.</p>
            <a href="index.php?f=user&m=katalog" class="btn btn-primary rounded-pill px-4">Cari Buku</a>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-borderless table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Buku</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach ($_SESSION['keranjang'] as $id_buku => $qty): 
                                $q = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
                                $buku = mysqli_fetch_assoc($q);
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="uploads/<?= $buku['gambar'] ?>" class="rounded-3 shadow-sm" style="width: 50px; height: 75px; object-fit: cover;" alt="<?= $buku['judul'] ?>">
                                        <div class="ms-3">
                                            <h6 class="fw-bold mb-1 col-md-8 text-truncate"><?= $buku['judul'] ?></h6>
                                            <small class="text-muted"><?= $buku['penulis'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= $qty ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="index.php?f=user&m=keranjang&act=delete&id=<?= $id_buku ?>" class="btn btn-outline-danger btn-sm rounded-circle" data-bs-toggle="tooltip" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 p-4 rounded-bottom-4">
                <form method="POST">
                    <div class="row align-items-end">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label small fw-bold text-muted">Tanggal Pengembalian</label>
                            <input type="date" name="tanggal_pengembalian" class="form-control rounded-pill" 
                                   min="<?= date('Y-m-d') ?>" 
                                   max="<?= date('Y-m-d', strtotime('+7 days')) ?>" 
                                   required 
                                   value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                            <div class="form-text small text-muted ms-2">Maksimal peminjaman 7 hari.</div>
                        </div>
                        <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
                             <a href="index.php?f=user&m=katalog" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" name="checkout" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                Selesaikan <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="alert alert-info mt-4 rounded-3 border-0 shadow-sm d-flex align-items-center">
            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
            <div>
                <small class="d-block fw-bold">Ketentuan Peminjaman:</small>
                <small>Buku harus dikembalikan sesuai tanggal yang dipilih. Keterlambatan akan dikenakan denda.</small>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'layout/footer.php'; ?>

<?php if ($alert_type == 'error_date'): ?>
<script>
    $(function() {
        showError('<?= $alert_msg ?>');
    });
</script>
<?php elseif ($alert_type == 'error_stock'): ?>
<script>
    $(function() {
        showError('<?= $alert_msg ?>');
    });
</script>
<?php elseif ($alert_type == 'success_checkout'): ?>
<script>
    $(function() {
        showSuccess('<?= $alert_msg ?>', () => {
            window.location.href = 'index.php?f=user&m=pinjaman';
        });
    });
</script>
<?php endif; ?>

<?php require_once 'layout/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>
        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Sedang memproses pembayaran...</p>
                </div>

                <?php 
                $processed = false;
                $success = false;
                if (isset($_GET['id'])) {
                    $id = $_GET['id'];
                    $today = date('Y-m-d');

                    $update = mysqli_query($conn, "UPDATE denda SET 
                                                    status_pembayaran = 'sudah_bayar', 
                                                    tanggal_bayar = '$today' 
                                                   WHERE id_pembayaran = '$id'");

                    $processed = true;
                    if ($update) {
                        $success = true;
                    }
                }
                ?>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<?php
if ($processed) {
    if ($success) {
        echo "<script>
            $(function() {
                showSuccess('Pembayaran denda telah dikonfirmasi lunas!', () => {
                    window.location.href = 'index.php?f=admin&m=denda/select';
                });
            });
        </script>";
    } else {
        echo "<script>
            $(function() {
                showError('Gagal memproses pembayaran.', () => {
                    window.location.href = 'index.php?f=admin&m=denda/select';
                });
            });
        </script>";
    }
} elseif (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?f=admin&m=denda/select';</script>";
}
?>

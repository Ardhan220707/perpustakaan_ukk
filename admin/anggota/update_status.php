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
                    <p class="mt-2 text-muted">Sedang memproses status...</p>
                </div>

                <?php
                $status_processed = false;
                $success = false;
                $msg = '';

                if (isset($_GET['id']) && isset($_GET['status'])) {
                    $id = (int)$_GET['id'];
                    $status = mysqli_real_escape_string($conn, $_GET['status']);

                    // Menggunakan mysqli_query langsung untuk menghindari die() dari helper query()
                    $update = mysqli_query($conn, "UPDATE users SET status = '$status' WHERE id_user = $id");
                    
                    $status_processed = true;
                    if ($update) {
                        $success = true;
                        $msg = ($status == '1') ? 'Akun berhasil diblokir' : 'Akun berhasil diaktifkan';
                    } else {
                        $success = false;
                        $msg = 'Gagal memproses status akun. Error: ' . mysqli_error($conn);
                    }
                }
                ?>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<?php
if ($status_processed) {
    if ($success) {
        echo "<script>
            $(function () {
                showSuccess('$msg', () => {
                    window.location.href = 'index.php?f=admin&m=anggota/select';
                });
            });
        </script>";
    } else {
        echo "<script>
            $(function () {
                showError('" . addslashes($msg) . "', () => {
                    window.location.href = 'index.php?f=admin&m=anggota/select';
                });
            });
        </script>";
    }
} elseif (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?f=admin&m=anggota/select';</script>";
}
?>

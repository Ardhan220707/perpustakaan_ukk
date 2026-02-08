<?php require_once 'layout/header.php';

$user = getAll("SELECT * FROM users WHERE role != 'admin'");
$no = 1;
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0">Data Anggota</h3>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="table-datatable">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user as $data): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= $data['username']; ?></td>
                                    <td><?= $data['email']; ?></td>
                                    <td><?= $data['alamat']; ?></td>
                                    <td class="text-center">
                                        <?php if ($data['status'] == '1'): ?>
                                            <span class="badge bg-soft-danger border border-danger border-opacity-10 text-danger">Diblokir</span>
                                        <?php else: ?>
                                            <span class="badge bg-soft-success border border-success border-opacity-10 text-success">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            <?php if ($data['role'] != 'admin'): ?>
                                                <?php if ($data['status'] == '2'): ?>
                                                    <a href="index.php?f=admin&m=anggota/update_status&id=<?= $data['id_user']; ?>&status=1"
                                                        class="btn btn-danger btn-sm confirm-block w-100" data-pesan="Blokir akun ini?">
                                                        <i class="bi bi-person-x"></i> Blokir
                                                    </a>
                                                <?php else: ?>
                                                    <a href="index.php?f=admin&m=anggota/update_status&id=<?= $data['id_user']; ?>&status=2"
                                                        class="btn btn-success btn-sm confirm-unblock w-100" data-pesan="Buka blokir akun ini?">
                                                        <i class="bi bi-person-check"></i> Aktifkan
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="javascript:void(0)" 
                                                    class="btn btn-warning btn-sm text-white w-100" 
                                                    onclick="confirmReset(<?= $data['id_user']; ?>)">
                                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <form id="deleteForm" method="post" style="display:none;">
                    <input type="hidden" name="id_user" id="delete_id">
                    <input type="hidden" name="hapus" value="1">
                </form>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<script>
    function confirmReset(id) {
        showConfirm('Password user ini akan direset menjadi "ukk-paket4"', function () {
            // Menggunakan AJAX untuk reset password
            $.ajax({
                url: 'index.php?f=admin&m=anggota/reset_password&id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Terjadi kesalahan koneksi: ' + error);
                }
            });
        });
    }

    function confirmDelete(id) {
        showConfirm('Data ini akan dihapus permanen', function () {
            window.location.href =
                'index.php?f=admin&m=anggota/select&hapus=1&id=' + id;
        });
    }

    $('.confirm-block, .confirm-unblock').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const pesan = $(this).data('pesan');

        showConfirm(pesan, function() {
            window.location.href = href;
        });
    });
</script>

<?php
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $hapus = query("DELETE FROM users WHERE id_user = $id");

    if ($hapus) {
        echo "<script>
            $(function () {
                showSuccess('Data berhasil dihapus', () => {
                    window.location.href = 'index.php?f=admin&m=anggota/select';
                });
            });
        </script>";
    } else {
        echo "<script>
            $(function () {
                showError('Data gagal dihapus');
            });
        </script>";
    }
}
?>
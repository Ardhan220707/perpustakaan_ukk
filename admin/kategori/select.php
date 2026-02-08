<?php require_once 'layout/header.php';
$kategori = getAll("SELECT * FROM kategori");
$no = 1;
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h3 class="fw-bold mb-0">Data Kategori Buku</h3>
                    <a href="index.php?f=admin&m=kategori/insert" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </a>
                </div>

                <!-- Card Table -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="table-datatable">
                                <thead>
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Kategori Buku</th>
                                        <th width="160">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($kategori as $k): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= $k['kategori']; ?></td>
                                            <td class="text-center">
                                                <a href="index.php?f=admin&m=kategori/update&id=<?= $k['id_kategori']; ?>"
                                                    class="btn btn-warning btn-sm me-1 text-white">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>

                                                <!-- membuat browser tau ini kode js, tetap dijalnkan tapi akan mengembalikan "undefined" -->
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                                                    onclick="confirmDelete(<?= $k['id_kategori']; ?>)">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                                <!-- <form action="" method="post" class="d-inline">
                                                    <input type="hidden" name="id_kategori"
                                                        value="<?= $k['id_kategori']; ?>">

                                                </form> -->
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <!-- End Card -->

                <!-- form delete -->
                <form id="deleteForm" method="post" style="display:none;">
                    <input type="hidden" name="id_kategori" id="delete_id">
                    <input type="hidden" name="hapus" value="1">
                </form>
            </main>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        showConfirm('Data ini akan dihapus permanen', function () {
            window.location.href =
                'index.php?f=admin&m=kategori/select&hapus=1&id=' + id;
        });
    }
</script>

<?php require_once 'layout/footer.php'; ?>
<?php

if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $hapus = query("DELETE FROM kategori WHERE id_kategori = $id");

    if($hapus) {
        echo "<script>
            $(function () {
                showSuccess('Data berhasil dihapus', () => {
                    window.location.href = 'index.php?f=admin&m=kategori/select';
                });
            });
        </script>";
    } else {
        echo "<script>
            $(function () {
                showError('Data gagal disimpan');
            });
        </script>";
    }
}

?>
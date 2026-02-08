<?php require_once 'layout/header.php';

$buku = getAll("SELECT * FROM buku
JOIN kategori
    ON buku.id_kategori = kategori.id_kategori");
$no = 1;
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0">Data Koleksi Buku</h3>
                    <a href="index.php?f=admin&m=buku/insert" class="btn btn-primary shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data Buku
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="table-datatable">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Sampul</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                                <th width="20%">Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($buku as $data): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <img src="uploads/<?= $data['gambar']; ?>" alt="Sampul" class="img-sampul">
                                    </td>
                                    <td class="fw-bold"><?= $data['judul']; ?></td>
                                    <td><span class="badge bg-indigo-soft border border-indigo border-opacity-10 text-primary"><?= $data['kategori']; ?></span></td>
                                    <td><?= $data['penulis']; ?></td>
                                    <td><?= $data['penerbit']; ?></td>
                                    <td class="text-center"><?= $data['tahun_terbit']; ?></td>
                                    <td class="text-center"><?= $data['stok']; ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?= (strlen($data['deskripsi']) > 60) ? substr($data['deskripsi'], 0, 60) . '...' : $data['deskripsi']; ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="index.php?f=admin&m=buku/update&id=<?= $data['id_buku']; ?>"
                                                class="btn btn-warning btn-sm text-white">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete(<?= $data['id_buku']; ?>)">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <form id="deleteForm" method="post" style="display:none;">
                    <input type="hidden" name="id_buku" id="delete_id">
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
                'index.php?f=admin&m=buku/select&hapus=1&id=' + id;
        });
    }
</script>


<?php require_once 'layout/footer.php'; ?>
<?php
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $hapus = query("DELETE FROM buku WHERE id_buku = $id");

    if ($hapus) {
        echo "<script>
            $(function () {
                showSuccess('Data berhasil dihapus', () => {
                    window.location.href = 'index.php?f=admin&m=buku/select';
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
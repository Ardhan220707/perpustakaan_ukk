<?php require_once 'layout/header.php';

ini_set("display_errors", 1);
error_reporting(E_ALL);

$kategori = query("SELECT * FROM kategori");
?>
<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4">
            <main>

                <div class="card shadow border-0 mx-auto" style="max-width: 800px;">
                    <div class="card-body p-4">

                        <h3 class="text-center fw-bold mb-4">
                            Tambah Data Buku
                        </h3>

                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="row g-3">

                                <!-- Gambar -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gambar Buku</label>
                                    <input type="file" class="form-control" name="gambar" required>
                                </div>

                                <!-- Kategori -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kategori Buku</label>
                                    <select name="id_kategori" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategori as $k): ?>
                                            <option value="<?= $k['id_kategori']; ?>">
                                                <?= $k['kategori']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Judul -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Judul Buku</label>
                                    <input type="text" class="form-control" name="judul" required>
                                </div>

                                <!-- Penulis -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Penulis Buku</label>
                                    <input type="text" class="form-control" name="penulis" required>
                                </div>

                                <!-- Penerbit -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Penerbit</label>
                                    <input type="text" class="form-control" name="penerbit" required>
                                </div>

                                <!-- Tahun -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Tahun Terbit</label>
                                    <input type="number" class="form-control" name="tahun" required>
                                </div>

                                <!-- Stok -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Stok</label>
                                    <input type="number" class="form-control" name="stok" required>
                                </div>

                                <!-- Deskripsi -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Deskripsi Buku</label>
                                    <textarea name="deskripsi" rows="3" class="form-control" required></textarea>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="index.php?f=admin&m=buku/select"
                                   class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>

                                <button type="submit" name="simpan"
                                        class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i> Simpan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </main>
        </div>
    </div>
</div>


<?php require_once 'layout/footer.php'; ?>

<?php
if (isset($_POST['simpan'])) {
    $imgName = $_FILES['gambar']['name'];
    $tmp     = $_FILES['gambar']['tmp_name'];

    $id_kategori = $_POST['id_kategori'];
    $judul       = $_POST['judul'];
    $penulis     = $_POST['penulis'];
    $penerbit    = $_POST['penerbit'];
    $tahun       = $_POST['tahun'];
    $stok        = $_POST['stok'];
    $deks        = $_POST['deskripsi'];

    $checkDuplicate = query("SELECT * FROM buku WHERE judul = '$judul' AND penulis = '$penulis'");

    if (mysqli_num_rows($checkDuplicate) > 0) {
        echo "<script>
            $(function () {
                showWarning('Buku dengan judul dan penulis yang sama sudah ada di sistem.');
            });
        </script>";
    } else {
        move_uploaded_file($tmp, "uploads/" . $imgName);

        $simpan = query("
            INSERT INTO buku 
            VALUES (NULL, '$imgName', '$id_kategori', '$judul', '$penulis', '$penerbit', '$tahun', '$stok', '$deks')
        ");

        if ($simpan) {
            echo "<script>
                $(function () {
                    showSuccess('Buku berhasil ditambahkan');
                    setTimeout(function () {
                        window.location.href = 'index.php?f=admin&m=buku/select';
                    }, 1700);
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
}

?>

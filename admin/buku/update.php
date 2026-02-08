<?php
require_once 'layout/header.php';

$id = $_GET['id'];

// Pastikan fungsi getOne mengembalikan array satu dimensi: ['judul' => '...', 'stok' => '...']
$data = getOne("SELECT * FROM buku 
                JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                WHERE id_buku = $id");

// var_dump($data); 
// die();

// Ambil semua kategori untuk isi dropdown
$kategori_list = getAll("SELECT * FROM kategori");
?>



<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0 text-primary">Update Data Buku</h3>
                    <a href="index.php?f=admin&m=buku/select" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="judul" class="form-control" value="<?= $data['judul']; ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <?php foreach ($kategori_list as $k): ?>
                                        <option value="<?= $k['id_kategori']; ?>"
                                            <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                                            <?= $k['kategori']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penulis</label>
                                    <input type="text" name="penulis" class="form-control"
                                        value="<?= $data['penulis']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control"
                                        value="<?= $data['penerbit']; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tahun Terbit</label>
                                    <input type="number" name="tahun_terbit" class="form-control"
                                        value="<?= $data['tahun_terbit']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Stok</label>
                                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"
                                    rows="5"><?= $data['deskripsi']; ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-4 text-center">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold d-block text-start">Sampul Saat Ini</label>
                                <img src="uploads/<?= $data['gambar']; ?>" class="preview-img mb-3" alt="Sampul">

                                <input type="file" name="gambar" class="form-control mb-2">
                                <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">

                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <button type="submit" name="update" class="btn btn-primary px-5 shadow">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
<?php
if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $id_kategori = $_POST['id_kategori'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // Logika Gambar
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_baru = $_FILES['gambar']['name'];

    if ($gambar_baru !== "") {
        // Jika ada file baru, upload dan gunakan nama baru
        $nama_file = $gambar_baru;
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $nama_file);
    } else {
        // Jika tidak ada file baru, tetap gunakan nama file lama
        $nama_file = $gambar_lama;
    }

    $checkDuplicate = query("SELECT * FROM buku WHERE judul = '$judul' AND penulis = '$penulis' AND id_buku != $id");

    if (mysqli_num_rows($checkDuplicate) > 0) {
        echo "<script>
            $(function () {
                showWarning('Buku dengan judul dan penulis yang sama sudah ada di sistem.');
            });
        </script>";
    } else {
        $sql = "UPDATE buku SET 
                id_kategori = '$id_kategori',
                judul = '$judul',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun',
                stok = '$stok',
                deskripsi = '$deskripsi',
                gambar = '$nama_file'
                WHERE id_buku = $id";

        $simpan = query($sql);

        if ($simpan) {
            echo "<script>
            $(function () {
                showSuccess('Data berhasil diperbarui');
                setTimeout(function () {
                    window.location.href = 'index.php?f=admin&m=buku/select';
                }, 1700);
            });
        </script>";
        } else {
            echo "<script>
            $(function () {
                showError('Data gagal diperbarui');
            });
        </script>";
        }
    }
}
?>
<?php
// if (isset($_POST['simpan'])) {
//     $judul = $_POST['judul'];
//     $id_kategori = $_POST['id_kategori'];
//     $penulis = $_POST['penulis'];
//     $penerbit = $_POST['penerbit'];
//     $deskripsi = $_POST['deskripsi'];

//     // Logika upload gambar sederhana
//     $gambar = $_POST['gambar'];
//     if (!empty($_FILES['gambar']['name'])) {
//         $gambar = $_FILES['gambar']['name'];
//         move_uploaded_file($_FILES['gambar']['tmp_temp'], 'uploads/' . $gambar);
//     }

//     $sql = "UPDATE buku SET 
//             id_kategori = '$id_kategori',
//             judul = '$judul',
//             penulis = '$penulis',
//             penerbit = '$penerbit',
//             deskripsi = '$deskripsi',
//             gambar = '$gambar'
//             WHERE id_buku = $id";

//     $simpan = query($sql);
//     if ($simpan) {
//         echo "<script>
//             $(function () {
//                 showSuccess('Data berhasil disimpan');
//                 setTimeout(function () {
//                     window.location.href = 'index.php?f=admin&m=buku/select';
//                 }, 1700);
//             });
//         </script>";
//     } else {
//         echo "<script>
//             $(function () {
//                 showError('Data gagal disimpan');
//             });
//         </script>";
//     }
// }
?>
<?php require_once 'layout/header.php'; ?>



<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4">
            <main>

                <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
                    <div class="card-body p-4">

                        <h3 class="text-center fw-bold mb-4">
                            Tambah Data Kategori Buku
                        </h3>

                        <form action="" method="post">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Kategori
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="kategori" 
                                    placeholder="Contoh: Novel, Sejarah, Teknologi"
                                    required
                                >
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a 
                                    href="index.php?f=admin&m=kategori/select" 
                                    class="btn btn-outline-secondary"
                                >
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>

                                <button 
                                    type="submit" 
                                    name="simpan" 
                                    class="btn btn-primary px-4"
                                >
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
    $kategori = $_POST['kategori'];

    $checkDuplicate = query("SELECT * FROM kategori WHERE kategori = '$kategori'");

    if (mysqli_num_rows($checkDuplicate) > 0) {
        echo "<script>
            $(function () {
                showWarning('Kategori dengan nama yang sama sudah ada.');
            });
        </script>";
    } else {
        $simpan = query("INSERT INTO kategori VALUES (NULL, '$kategori')");

        if ($simpan) {
            echo "<script>
                $(function () {
                    showSuccess('Data berhasil disimpan');
                    setTimeout(function () {
                        window.location.href = 'index.php?f=admin&m=kategori/select';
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

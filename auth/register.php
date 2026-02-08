<?php require_once 'layout/header.php' ?>

<div class="container-fluid auth-bg min-vh-100 d-flex justify-content-center align-items-center px-4 py-5">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5 position-relative" style="z-index: 1;">

        <div class="card register-card shadow-lg border-0 rounded-4 p-4 p-md-5">
            <!-- Header -->
            <div class="text-center mb-4">
                <div class="app-icon-lg mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.5px;">Buat Akun Baru</h4>
                <p class="text-secondary small">
                    Lengkapi data diri untuk mendaftar
                </p>
            </div>

            <!-- Form Register -->
            <form method="post">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" name="username" placeholder="Username" maxlength="20" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" name="email" placeholder="email@contoh.com" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" name="password" placeholder="••••••••" maxlength="20" required>
                    </div>
                    <div class="form-text small text-muted ms-2">Maksimal 20 karakter.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Alamat Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-geo-alt"></i></span>
                        <textarea class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" rows="2" name="alamat" placeholder="Jln. Contoh No. 123, Kota..." required></textarea>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm fw-bold mb-4" style="background: linear-gradient(to right, var(--primary-color), var(--primary-hover)); border: none;">
                    Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </button>

                <p class="text-center text-secondary small mb-0">
                    Sudah punya akun?
                    <a href="index.php?f=auth&m=login" class="text-primary fw-bold text-decoration-none ms-1">Login disini</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php' ?>
<?php

if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $alamat = $_POST['alamat'];

    if (strlen($username) > 20 || strlen($pass) > 20) {
        echo "<script>
            $(function () {
                showError('Username/Password maksimal 20 karakter');
            });
        </script>";
        exit;
    }

    $cek_username = query("SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        echo "<script>
            $(function () {
                showError('Username sudah digunakan');
            });
        </script>";
        exit;
    }

    $cek_email = query("SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>
            $(function () {
                showError('Email sudah terdaftar');
            });
        </script>";
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $insert = query("INSERT INTO users (username, email, password, alamat, role) VALUES ('$username', '$email', '$hash', '$alamat', 'user')");

    if ($insert) {
        echo "<script>
        $(function () {
            showSuccess('Berhasil Register');
            setTimeout(function () {
                window.location.href = 'index.php?f=auth&m=login';
            }, 1700);
        });
    </script>";
    } else {
        echo "<script>
        $(function () {
            showError('Sistem Error');
        });
    </script>";
    }
}
?>
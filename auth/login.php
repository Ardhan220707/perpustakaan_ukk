<?php require_once 'layout/header.php' ?>

<div class="container-fluid auth-bg min-vh-100 d-flex justify-content-center align-items-center px-4">
    <div class="col-12 col-sm-10 col-md-6 col-lg-4 position-relative" style="z-index: 1;">

        <div class="card login-card shadow-lg border-0 rounded-4 p-4 p-md-5">
            <!-- Header -->
            <div class="text-center mb-5">
                <div class="app-icon-lg mb-4">
                    <i class="bi bi-book-half"></i>
                </div>
                <h4 class="fw-bold mb-2 text-dark" style="letter-spacing: -0.5px;">Selamat Datang</h4>
                <p class="text-secondary small">
                    Masuk untuk mengakses perpustakaan digital
                </p>
            </div>

            <!-- Form -->
            <form method="post">
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" name="username" placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-4"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control bg-light border-start-0 ps-2 py-2 rounded-end-4" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <!-- <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label text-secondary small" for="remember">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="text-decoration-none small text-primary fw-medium">Lupa password?</a>
                </div> -->

                <button type="submit" name="submit" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm fw-bold mb-4" style="background: linear-gradient(to right, var(--primary-color), var(--primary-hover)); border: none;">
                    Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </button>

                <p class="text-center text-secondary small mb-0">
                    Belum memiliki akun?
                    <a href="index.php?f=auth&m=register" class="text-primary fw-bold text-decoration-none ms-1">Daftar disini</a>
                </p>
            </form>
        </div>

        <div class="text-center mt-4 text-muted small opacity-50">
            &copy; <?= date('Y') ?> Perpustakaan Digital. All rights reserved.
        </div>

    </div>
</div>

<?php require_once 'layout/footer.php' ?>

<?php
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    echo "<script>
        $(function () {
            showSuccess('Berhasil keluar dari sistem');
        });
    </script>";
}

if (isset($_POST['submit'])) {

    // session_start();

    $username = $_POST['username'];
    $pass     = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ? LIMIT 1"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {

            if ($user['status'] == '1') {
                echo "<script>
                    $(function () {
                        showError('Akun Anda diblokir. Silakan hubungi admin.');
                    });
                </script>";
            } else {
                $_SESSION['login'] = true;
                $_SESSION['user']  = $user;

                if ($user['role'] === 'admin') {
                    echo "<script>
                        $(function () {
                            showSuccess('Berhasil Login');
                            setTimeout(() => {
                                window.location.href = 'index.php?f=admin&m=dashboard/index';
                            }, 1500);
                        });
                    </script>";
                } else {
                    echo "<script>
                        $(function () {
                            showSuccess('Berhasil Login');
                            setTimeout(() => {
                                window.location.href = 'index.php?f=user&m=dashboard';
                            }, 1500);
                        });
                    </script>";
                }
            }

        } else {
            echo "<script>
                $(function () {
                    showError('Password salah');
                });
            </script>";
        }

    } else {
        echo "<script>
            $(function () {
                showError('Username tidak terdaftar');
            });
        </script>";
    }
}
?>

?>
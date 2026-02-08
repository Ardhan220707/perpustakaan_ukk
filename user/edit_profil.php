<?php 
require_once 'layout/header.php'; 
require_once 'layout/navbar-user.php'; 

$id_user = $_SESSION['user']['id_user'];
$alert = '';

if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $password = $_POST['password'];

    // Update query preparation
    if (!empty($password)) {
        // If password is changed, hash it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username = '$username', email = '$email', alamat = '$alamat', password = '$hashed_password' WHERE id_user = $id_user";
    } else {
        // If password is not changed
        $sql = "UPDATE users SET username = '$username', email = '$email', alamat = '$alamat' WHERE id_user = $id_user";
    }

    $update = query($sql);

    if ($update) {
        // Update session data
        $_SESSION['user']['username'] = $username;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['alamat'] = $alamat;
        
        $alert = "showSuccess('Profil berhasil diperbarui');
                 setTimeout(function() {
                     window.location.href = 'index.php?f=user&m=profil';
                 }, 1700);";
    } else {
        $alert = "showError('Gagal memperbarui profil');";
    }
}

// Fetch user data AFTER optional update
$user = getOne("SELECT * FROM users WHERE id_user = $id_user");
?>



<div class="container-fluid py-4 mb-5" style="max-width: 600px;">
    
    <div class="card border-0 shadow-soft rounded-4 overflow-hidden mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4 text-center">Edit Profil</h4>
            
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" name="username" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['username']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Alamat</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt text-muted"></i></span>
                        <textarea name="alamat" class="form-control bg-light border-0" rows="3" required><?= htmlspecialchars($user['alamat']) ?></textarea>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 1px;">Ubah Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-key text-muted"></i></span>
                        <input type="password" name="password" class="form-control bg-light border-0" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <small class="text-muted mt-1 d-block">Biarkan kosong jika tidak ingin mengganti password Anda.</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary py-3 rounded-4 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="index.php?f=user&m=profil" class="btn btn-light py-3 rounded-4 fw-bold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<?php if ($alert): ?>
<script>
    $(function() {
        <?= $alert ?>
    });
</script>
<?php endif; ?>

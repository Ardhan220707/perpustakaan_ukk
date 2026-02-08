<?php 
require_once 'layout/header.php'; 
require_once 'layout/navbar-user.php'; 

$id_user = $_SESSION['user']['id_user'];
$user = getOne("SELECT * FROM users WHERE id_user = $id_user");

$user_name = $user['username'];
$user_subtitle = $user['email'];

// Real-time stats
$total_terpinjam = getOne("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status_peminjaman = '2'")['total'];
$total_selesai = getOne("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status_peminjaman = '3'")['total'];
$total_denda = getOne("SELECT SUM(jumlah_denda) as total FROM denda 
                        JOIN peminjaman ON denda.id_peminjaman = peminjaman.id_peminjaman 
                        WHERE peminjaman.id_user = $id_user AND denda.status_pembayaran = 'belum_bayar'")['total'] ?? 0;

// Scoring/Rank logic
if ($total_selesai >= 10) {
    $skor = 'Elite';
} elseif ($total_selesai >= 5) {
    $skor = 'Reader';
} else {
    $skor = 'Newbie';
}
?>



<div class="container-fluid py-4 mb-5" style="max-width: 600px;">
    
    <!-- Profile Header -->
    <div class="text-center mb-5">
        <div class="position-relative d-inline-block mb-3">
            <div class="rounded-circle p-1 bg-white avatar-glow">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=0D6EFD&color=fff&size=128" class="rounded-circle" width="100" height="100" alt="Avatar">
            </div>
            <span class="position-absolute bottom-0 end-0 p-2 bg-primary border border-2 border-white rounded-circle"></span>
        </div>
        <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user_name) ?></h4>
        <p class="text-muted small mb-0"><?= htmlspecialchars($user_subtitle) ?></p>
    </div>

    <!-- Stats Cards (Soft Style) -->
    <div class="card border-0 shadow-soft rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-4">
            <div class="row text-center g-0">
                <div class="col-4">
                    <div class="py-2">
                        <h5 class="fw-bold text-primary mb-1"><?= $total_terpinjam ?></h5>
                        <small class="text-muted fw-medium" style="font-size: 0.7rem;">TERPINJAM</small>
                    </div>
                </div>
                <div class="col-4 border-start border-end border-light">
                    <div class="py-2">
                        <h5 class="fw-bold text-danger mb-1">Rp <?= number_format($total_denda, 0, ',', '.') ?></h5>
                        <small class="text-muted fw-medium" style="font-size: 0.7rem;">DENDA</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="py-2">
                        <h5 class="fw-bold text-success mb-1"><?= $skor ?></h5>
                        <small class="text-muted fw-medium" style="font-size: 0.7rem;">RANK</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Section -->
    <div class="d-flex justify-content-between align-items-center mb-2 px-3">
        <p class="text-muted small fw-bold mb-0 opacity-75">INFORMASI PRIBADI</p>
        <a href="index.php?f=user&m=edit_profil" class="text-decoration-none small fw-bold text-primary">
            <i class="bi bi-pencil-square me-1"></i> Edit Profil
        </a>
    </div>
    <div class="card border-0 shadow-soft rounded-4 overflow-hidden mb-4">
        <div class="list-group list-group-flush">
            <div class="list-group-item border-0 py-3 px-4 d-flex align-items-center list-hover">
                <div class="rounded-circle bg-soft-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-person text-primary"></i>
                </div>
                <div class="flex-grow-1">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Username</small>
                    <span class="fw-medium text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($user['username']) ?></span>
                </div>
            </div>
            <div class="list-group-item border-light py-3 px-4 d-flex align-items-center list-hover">
                <div class="rounded-circle bg-soft-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-envelope text-primary"></i>
                </div>
                <div class="flex-grow-1">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Email</small>
                    <span class="fw-medium text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($user['email']) ?></span>
                </div>
            </div>
            <div class="list-group-item border-light py-3 px-4 d-flex align-items-center list-hover">
                <div class="rounded-circle bg-soft-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-geo-alt text-primary"></i>
                </div>
                <div class="flex-grow-1">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Alamat</small>
                    <span class="fw-medium text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($user['alamat']) ?></span>
                </div>
            </div>

        </div>
    </div>

    <!-- Logout Button -->
    <button type="button" class="btn btn-soft-danger btn-logout w-100 py-3 rounded-4 shadow-sm mb-4 d-flex align-items-center justify-content-center gap-2" >
        <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
    </button>
    
    <div style="height: 50px;"></div>
</div>


<?php require_once 'layout/footer.php'; ?>
<script>
$(document).ready(function() {
    $('.btn-logout').on('click', function(e) {
        e.preventDefault();
        showConfirm('Anda harus login kembali untuk mengakses perpustakaan.', function() {
            window.location.href = 'auth/logout.php';
        });
    });
});
</script>
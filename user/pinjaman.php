 <?php 
require_once 'layout/header.php'; 
require_once 'layout/navbar-user.php'; 

// Ambil ID User dari session (pastikan sudah ada session_start di header)
$id_user = $_SESSION['user']['id_user']; 

// Handle Request Return
$return_success = false;
if (isset($_GET['act']) && $_GET['act'] == 'ajukan_kembali' && isset($_GET['id'])) {
    $id_peminjaman_raw = $_GET['id'];
    // Handle comma separated IDs if necessary as per admin logic
    $ids_to_return = explode(',', $id_peminjaman_raw);
    foreach($ids_to_return as $id_p) {
        $id_p = trim($id_p);
        if(!empty($id_p)) {
            $update = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = '4' WHERE id_peminjaman = '$id_p' AND id_user = '$id_user'");
            if ($update) {
                $return_success = true;
            }
        }
    }
}

// Query untuk Menunggu Persetujuan (Grouped by Session)
$menunggu = getAll("SELECT p.tanggal_peminjaman, p.tanggal_pengembalian, p.status_peminjaman,
                           GROUP_CONCAT(b.judul SEPARATOR ', ') as daftar_buku,
                           GROUP_CONCAT(b.gambar) as gambars,
                           GROUP_CONCAT(p.id_peminjaman) as ids
                    FROM peminjaman p 
                    JOIN buku b ON p.id_buku = b.id_buku 
                    WHERE p.id_user = $id_user AND p.status_peminjaman = '1' 
                    GROUP BY p.tanggal_peminjaman, p.status_peminjaman
                    ORDER BY p.tanggal_peminjaman DESC");

// Query untuk Peminjaman Aktif (Grouped by Session)
$pinjaman_aktif = getAll("SELECT p.tanggal_peminjaman, p.tanggal_pengembalian, p.status_peminjaman,
                                 GROUP_CONCAT(b.judul SEPARATOR ', ') as daftar_buku,
                                 GROUP_CONCAT(b.gambar) as gambars,
                                 GROUP_CONCAT(p.id_peminjaman) as ids
                          FROM peminjaman p 
                          JOIN buku b ON p.id_buku = b.id_buku 
                          WHERE p.id_user = $id_user AND (p.status_peminjaman = '2' OR p.status_peminjaman = '4')
                          GROUP BY p.tanggal_peminjaman, p.status_peminjaman
                          ORDER BY p.tanggal_peminjaman DESC");

// Query untuk Riwayat Peminjaman (Grouped by Session)
$riwayat_pinjam = getAll("SELECT p.tanggal_peminjaman, p.tanggal_pengembalian, p.status_peminjaman,
                                 GROUP_CONCAT(b.judul SEPARATOR ', ') as daftar_buku,
                                 GROUP_CONCAT(b.gambar) as gambars,
                                 GROUP_CONCAT(p.id_peminjaman) as ids
                          FROM peminjaman p 
                          JOIN buku b ON p.id_buku = b.id_buku 
                          WHERE p.id_user = $id_user AND (p.status_peminjaman = '3' OR p.status_peminjaman = '0')
                          GROUP BY p.tanggal_peminjaman, p.status_peminjaman
                          ORDER BY p.tanggal_peminjaman DESC");
?>



<div class="container py-4 mb-5" style="max-width: 800px;">
    <div class="d-flex align-items-center mb-4 px-2">
        <h5 class="fw-bold m-0 text-dark">Aktivitas Pinjaman</h5>
    </div>

    <ul class="nav nav-pills nav-justified mb-4 bg-white shadow-sm rounded-pill p-1" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill py-2 small fw-bold" data-bs-toggle="pill" data-bs-target="#menunggu">
                <i class="bi bi-hourglass me-1"></i> <br> Menunggu
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill py-2 small fw-bold" data-bs-toggle="pill" data-bs-target="#aktif">
                <i class="bi bi-journal-text me-1"></i> <br> Dipinjam
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill py-2 small fw-bold" data-bs-toggle="pill" data-bs-target="#riwayat">
                <i class="bi bi-clock-history me-1"></i>  <br>Riwayat
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        
        <!-- Tab Menunggu -->
        <div class="tab-pane fade show active" id="menunggu" role="tabpanel">
            <?php if (empty($menunggu)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-hourglass-split fs-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-2">Tidak ada permintaan menunggu.</p>
                </div>
            <?php else: ?>
                <?php foreach ($menunggu as $data): ?>
                <div class="card hover-card-activity border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-3 col-md-2 position-relative">
                                <?php $images = explode(',', $data['gambars']); ?>
                                <img src="uploads/<?= $images[0] ?>" class="img-fluid rounded-3 shadow-sm" alt="cover">
                                <?php if(count($images) > 1): ?>
                                    <span class="position-absolute top-100 start-100 translate-middle badge rounded-pill bg-primary border border-light" style="font-size: 0.6rem;">
                                        +<?= count($images)-1 ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="col-9 col-md-10 ps-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="col-8 p-0">
                                        <h6 class="fw-bold mb-0 text-dark text-truncate"><?= htmlspecialchars($data['daftar_buku']) ?></h6>
                                        <a href="index.php?f=user&m=pinjaman_detail&id=<?= $data['ids'] ?>" class="text-primary x-small fw-bold text-decoration-none" style="font-size: 0.7rem;">Lihat Detail <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                    <span class="badge bg-soft-primary rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                        <i class="bi bi-clock"></i> Menunggu
                                    </span>
                                </div>
                                <div class="small text-muted">
                                    <span>Tgl Request: <b class="text-dark"><?= date('d M Y', strtotime($data['tanggal_peminjaman'])) ?></b></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Dipinjam -->
        <div class="tab-pane fade" id="aktif" role="tabpanel">
            <?php if (empty($pinjaman_aktif)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-book fs-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-2">Kamu tidak memiliki pinjaman aktif.</p>
                    <a href="index.php?f=user&m=katalog" class="btn btn-primary btn-sm rounded-pill px-4">Cari Buku</a>
                </div>
            <?php else: ?>
                <?php foreach ($pinjaman_aktif as $data): ?>
                <div class="card hover-card-activity border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-3 col-md-2 position-relative">
                                <?php $images = explode(',', $data['gambars']); ?>
                                <img src="uploads/<?= $images[0] ?>" class="img-fluid rounded-3 shadow-sm" alt="cover">
                                <?php if(count($images) > 1): ?>
                                    <span class="position-absolute top-100 start-100 translate-middle badge rounded-pill bg-primary border border-light" style="font-size: 0.6rem;">
                                        +<?= count($images)-1 ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="col-9 col-md-10 ps-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="col-8 p-0">
                                        <h6 class="fw-bold mb-0 text-dark text-truncate"><?= htmlspecialchars($data['daftar_buku']) ?></h6>
                                        <a href="index.php?f=user&m=pinjaman_detail&id=<?= $data['ids'] ?>" class="text-primary x-small fw-bold text-decoration-none" style="font-size: 0.7rem;">Lihat Detail <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                    <?php if ($data['status_peminjaman'] == '4'): ?>
                                        <span class="badge bg-warning text-dark rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                            <i class="bi bi-clock-history"></i> Konfirmasi
                                        </span>
                                    <?php else: ?>
                                        <?php if (time() > strtotime($data['tanggal_pengembalian'])): ?>
                                            <span class="badge bg-danger text-white rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                                <i class="bi bi-exclamation-triangle"></i> Jatuh Tempo
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-soft-warning rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                                <i class="bi bi-hourglass-split"></i> Belum Kembali
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted mb-2">
                                    <span>Tgl Pinjam: <b class="text-dark"><?= date('d M Y', strtotime($data['tanggal_peminjaman'])) ?></b></span>
                                </div>
                                <div class="p-2 rounded-3 bg-light d-flex align-items-center mb-3 <?= time() > strtotime($data['tanggal_pengembalian']) ? 'border border-danger border-opacity-25' : '' ?>">
                                    <i class="bi bi-calendar-event text-danger me-2 small"></i>
                                    <span class="small fw-bold text-danger">
                                        <?= time() > strtotime($data['tanggal_pengembalian']) ? 'TELAT SEJAK: ' : 'Batas Kembali: ' ?>
                                        <?= date('d M Y', strtotime($data['tanggal_pengembalian'])) ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if ($data['status_peminjaman'] == '4'): ?>
                                        <button class="btn btn-warning btn-sm rounded-pill px-3 text-white" disabled style="font-size: 0.75rem;">
                                            <i class="bi bi-hourglass-split me-1"></i> Menunggu Konfirmasi
                                        </button>
                                    <?php else: ?>
                                        <a href="index.php?f=user&m=pinjaman&act=ajukan_kembali&id=<?= $data['ids'] ?>" class="btn btn-primary btn-sm rounded-pill px-3 confirm-return" data-pesan="Ajukan pengembalian seluruh buku ini?">
                                            <i class="bi bi-arrow-return-left me-1"></i> Ajukan Pengembalian
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Riwayat -->
        <div class="tab-pane fade" id="riwayat" role="tabpanel">
            <?php 
            $riwayat_ditolak = [];
            $riwayat_selesai = [];
            foreach ($riwayat_pinjam as $rp) {
                if ($rp['status_peminjaman'] == '0') {
                    $riwayat_ditolak[] = $rp;
                } else {
                    $riwayat_selesai[] = $rp;
                }
            }
            ?>
            
            <!-- Section: Ditolak -->
            <div class="mb-5">
                <h6 class="fw-bold text-danger mb-3 ps-1 border-start border-4 border-danger">&nbsp;Permintaan Ditolak</h6>
                <?php if (empty($riwayat_ditolak)): ?>
                    <div class="text-center py-4 bg-light rounded-3 mb-3">
                        <p class="text-muted small m-0">Tidak ada permintaan yang ditolak.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($riwayat_ditolak as $data): ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-3 opacity-75 grayscale-hover">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-3 col-md-2">
                                     <?php $images = explode(',', $data['gambars']); ?>
                                    <img src="uploads/<?= $images[0] ?>" class="img-fluid rounded-3 filter-grayscale" style="width: 100%;" alt="cover">
                                </div>
                                <div class="col-9 col-md-10 ps-3">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="col-8 p-0">
                                            <h6 class="fw-bold mb-0 text-secondary text-truncate"><?= htmlspecialchars($data['daftar_buku']) ?></h6>
                                            <a href="index.php?f=user&m=pinjaman_detail&id=<?= $data['ids'] ?>" class="text-secondary x-small fw-bold text-decoration-none opacity-75" style="font-size: 0.7rem;">Lihat Detail <i class="bi bi-chevron-right"></i></a>
                                        </div>
                                        <span class="badge bg-soft-danger rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                            <i class="bi bi-x-circle"></i> Ditolak
                                        </span>
                                    </div>
                                    <p class="small text-muted mb-3">
                                        Status terakhir pada: <b><?= date('d M Y', strtotime($data['tanggal_peminjaman'])) ?></b>
                                    </p>
                                    <div class="d-flex justify-content-end">
                                        <button class="btn btn-light btn-sm rounded-pill px-3 text-danger border" disabled style="font-size: 0.75rem;">Permintaan Ditolak</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Section: Selesai -->
            <div>
                <h6 class="fw-bold text-success mb-3 ps-1 border-start border-4 border-success">&nbsp;Riwayat Peminjaman Selesai</h6>
                <?php if (empty($riwayat_selesai)): ?>
                    <div class="text-center py-4 bg-light rounded-3">
                         <i class="bi bi-folder-x fs-1 text-muted opacity-25"></i>
                        <p class="text-muted mt-2">Belum ada riwayat peminjaman selesai.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($riwayat_selesai as $data): ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-3 opacity-75 grayscale-hover">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-3 col-md-2">
                                    <?php $images = explode(',', $data['gambars']); ?>
                                    <img src="uploads/<?= $images[0] ?>" class="img-fluid rounded-3 filter-grayscale" style="width: 100%;" alt="cover">
                                </div>
                                <div class="col-9 col-md-10 ps-3">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="col-8 p-0">
                                            <h6 class="fw-bold mb-0 text-secondary text-truncate"><?= htmlspecialchars($data['daftar_buku']) ?></h6>
                                            <a href="index.php?f=user&m=pinjaman_detail&id=<?= $data['ids'] ?>" class="text-secondary x-small fw-bold text-decoration-none opacity-75" style="font-size: 0.7rem;">Lihat Detail <i class="bi bi-chevron-right"></i></a>
                                        </div>
                                        <span class="badge bg-soft-success rounded-pill small fw-normal" style="font-size: 0.7rem;">
                                            <i class="bi bi-check-circle"></i> Selesai
                                        </span>
                                    </div>
                                    <p class="small text-muted mb-3">
                                        Selesai pada: <b><?= date('d M Y', strtotime($data['tanggal_pengembalian'])) ?></b>
                                    </p>
                                    <div class="d-flex justify-content-end">
                                        <button class="btn btn-light btn-sm rounded-pill px-3 text-muted border" disabled style="font-size: 0.75rem;">Telah Dikembalikan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<script>
    $('.confirm-return').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const pesan = $(this).data('pesan');

        showConfirm(pesan, () => {
             window.location.href = href;
        });
    });
</script>

<?php if ($return_success): ?>
<script>
    $(function() {
        showSuccess('Permintaan pengembalian berhasil dikirim. Tunggu konfirmasi admin.', () => {
            window.location.href = 'index.php?f=user&m=pinjaman';
        });
    });
</script>
<?php endif; ?>
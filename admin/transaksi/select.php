<?php require_once 'layout/header.php';
$kategori = getAll("SELECT * FROM kategori");
$no = 1;

// Query to get grouped transactions (Batch)
$query = "SELECT 
            p.id_user, 
            p.tanggal_peminjaman, 
            p.tanggal_pengembalian, 
            p.status_peminjaman,
            u.username,
            GROUP_CONCAT(b.judul SEPARATOR ', ') as daftar_buku,
            GROUP_CONCAT(p.id_peminjaman) as ids
          FROM peminjaman p 
          JOIN users u ON p.id_user = u.id_user 
          JOIN buku b ON p.id_buku = b.id_buku 
          GROUP BY p.id_user, p.tanggal_peminjaman, p.status_peminjaman
          ORDER BY p.tanggal_peminjaman DESC";
$transaksi = getAll($query);
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>

        <div class="col-md-9 col-lg-10 mt-4">
            <main class="main-card">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="mb-0 fw-bold text-dark">Data Transaksi Peminjaman</h5>
                </div>
                
                <div class="table-responsive">
                    <table id="table-datatable" class="table table-hover align-middle mb-0" style="width:100%">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" style="width: 5%;">No</th>
                                <th style="width: 20%;">Peminjam</th>
                                <th style="width: 25%;">Buku</th>
                                <th style="width: 15%;">Tgl Pinjam</th>
                                <th style="width: 15%;">Tgl Kembali</th>
                                <th class="text-center" style="width: 10%;">Status</th>
                                <th class="text-center" style="width: 10%;">Aksi</th>
                                <th class="text-center" style="width: 10%;">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($transaksi as $data): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-secondary"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($data['username']) ?></div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;" title="<?= htmlspecialchars($data['daftar_buku']) ?>">
                                        <span class="fw-medium"><?= htmlspecialchars($data['daftar_buku']) ?></span>
                                    </div>
                                    <?php 
                                        $book_count = count(explode(',', $data['ids']));
                                        if($book_count > 1):
                                    ?>
                                        <small class="badge bg-light text-muted border rounded-pill mt-1" style="font-size: 0.65rem;">
                                            <?= $book_count ?> Buku
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($data['tanggal_peminjaman'])) ?></td>
                                <td>
                                    <?php 
                                        $tgl_kembali = strtotime($data['tanggal_pengembalian']);
                                        $is_overdue = ($data['status_peminjaman'] == '2' && time() > $tgl_kembali);
                                        $text_class = $is_overdue ? 'text-danger fw-bold' : '';
                                    ?>
                                    <span class="<?= $text_class ?>">
                                        <?= date('d/m/Y', $tgl_kembali) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($data['status_peminjaman'] == '1'): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 px-3 rounded-pill">Menunggu</span>
                                    <?php elseif ($data['status_peminjaman'] == '2'): ?>
                                        <?php if (time() > strtotime($data['tanggal_pengembalian'])): ?>
                                            <span class="badge bg-soft-danger border border-danger border-opacity-10 px-3 rounded-pill text-danger">Jatuh Tempo</span>
                                        <?php else: ?>
                                            <span class="badge bg-soft-primary border border-primary border-opacity-10 px-3 rounded-pill text-primary">Dipinjam</span>
                                        <?php endif; ?>
                                    <?php elseif ($data['status_peminjaman'] == '3'): ?>
                                        <span class="badge bg-soft-success border border-success border-opacity-10 px-3 rounded-pill text-success">Selesai</span>
                                    <?php elseif ($data['status_peminjaman'] == '4'): ?>
                                        <span class="badge bg-soft-warning border border-warning border-opacity-10 px-3 rounded-pill text-warning">Req Kembali</span>
                                    <?php elseif ($data['status_peminjaman'] == '0'): ?>
                                        <span class="badge bg-soft-danger border border-danger border-opacity-10 px-3 rounded-pill text-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                    <?php if ($data['status_peminjaman'] == '1'): ?>
                                        <a href="index.php?f=admin&m=transaksi/update&act=approve&id=<?= $data['ids'] ?>" class="btn btn-success btn-sm rounded-circle confirm-action" data-bs-toggle="tooltip" title="Setujui Semua" data-pesan="Setujui seluruh paket peminjaman ini?">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <a href="index.php?f=admin&m=transaksi/update&act=reject&id=<?= $data['ids'] ?>" class="btn btn-danger btn-sm rounded-circle confirm-action" data-bs-toggle="tooltip" title="Tolak Semua" data-pesan="Tolak seluruh paket peminjaman ini?">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    <?php elseif ($data['status_peminjaman'] == '4'): ?>
                                        <a href="index.php?f=admin&m=transaksi/update&act=return&id=<?= $data['ids'] ?>" class="btn btn-warning btn-sm rounded-circle confirm-action text-dark" data-bs-toggle="tooltip" title="Terima Semua Pengembalian" data-pesan="Setujui pengembalian seluruh buku ini?">
                                            <i class="bi bi-box-arrow-in-down"></i>
                                        </a>
                                    <?php elseif ($data['status_peminjaman'] == '2'): ?>
                                        <button class="btn btn-light btn-sm rounded-pill px-2 text-muted border" disabled style="font-size: 0.7rem;">
                                            Dipinjam
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-light btn-sm rounded-pill px-2 text-muted border" disabled style="font-size: 0.7rem;">
                                            Selesai
                                        </button>
                                    <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?f=admin&m=transaksi/detail&id=<?= $data['ids'] ?>" class="btn btn-soft-info bg-warning btn-sm rounded-circle" data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="bi bi-eye "></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<script>
    $('.confirm-action').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const pesan = $(this).data('pesan');

        showConfirm(pesan, () => {
             window.location.href = href;
        });
    });
</script>





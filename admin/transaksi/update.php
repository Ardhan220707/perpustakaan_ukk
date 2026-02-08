<?php require_once 'layout/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'layout/side-admin.php'; ?>
        <div class="col-md-9 col-lg-10 mt-4 px-md-5">
            <main class="main-card">
                <?php
                // 1. Convert comma-separated IDs to array
                $ids = explode(',', $_GET['id']);
                $success_count = 0;
                $has_overdue = false;
                $act = $_GET['act'] ?? '';

                foreach ($ids as $id_peminjaman) {
                    $id_peminjaman = trim($id_peminjaman);
                    if (empty($id_peminjaman)) continue;

                    // Get Single Transaction Data for each ID
                    $query_check = "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'";
                    $check = mysqli_query($conn, $query_check);
                    $data = mysqli_fetch_assoc($check);

                    if (!$data) continue;

                    if ($act == 'approve') {
                        if ($data['status_peminjaman'] == '1') {
                            $update = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = '2' WHERE id_peminjaman = '$id_peminjaman'");
                            if ($update) $success_count++;
                        }
                    } elseif ($act == 'reject') {
                        if ($data['status_peminjaman'] == '1') {
                            // Manual Stock Increase for Rejection
                            $id_buku = $data['id_buku'];
                            mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
                            $update = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = '0' WHERE id_peminjaman = '$id_peminjaman'");
                            if ($update) $success_count++;
                        }
                    } elseif ($act == 'return') {
                        if ($data['status_peminjaman'] == '4' || $data['status_peminjaman'] == '2') {
                            $today = date('Y-m-d');
                            $tgl_kembali = $data['tanggal_pengembalian'];

                            $update = mysqli_query($conn, "UPDATE peminjaman SET status_peminjaman = '3' WHERE id_peminjaman = '$id_peminjaman'");
                            if ($update) {
                                $success_count++;
                                // Check & Calculate Fine (Denda) per book
                                if ($today > $tgl_kembali) {
                                    $has_overdue = true;
                                    $datetime1 = new DateTime($tgl_kembali);
                                    $datetime2 = new DateTime($today);
                                    $interval = $datetime1->diff($datetime2);
                                    $days_late = $interval->days;
                                    
                                    $denda_per_hari = 1000; 
                                    $total_denda = $days_late * $denda_per_hari;

                                    if ($total_denda > 0) {
                                        mysqli_query($conn, "INSERT INTO denda (id_peminjaman, jumlah_denda, status_pembayaran) VALUES ('$id_peminjaman', '$total_denda', 'belum_bayar')");
                                    }
                                }
                            }
                        }
                    }
                }
                ?>
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Sedang memproses data...</p>
                </div>
            </main>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>

<?php
if ($success_count > 0) {
    $message = $has_overdue ? "Transaksi berhasil diproses! Peringatan: Terdapat peminjaman yang sudah jatuh tempo/telat." : "$success_count data transaksi berhasil diproses!";
    
    echo "<script>
        $(function() {
            if (" . ($has_overdue ? "true" : "false") . ") {
                showWarning('$message', () => {
                    window.location.href = 'index.php?f=admin&m=transaksi/select';
                });
            } else {
                showSuccess('$message', () => {
                    window.location.href = 'index.php?f=admin&m=transaksi/select';
                });
            }
        });
    </script>";
} else {
    echo "<script>
        $(function() {
            showError('Tidak ada data yang berhasil diproses.', () => {
                window.location.href = 'index.php?f=admin&m=transaksi/select';
            });
        });
    </script>";
}
?>

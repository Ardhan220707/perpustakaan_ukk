<?php
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $new_password = password_hash("ukk-paket4", PASSWORD_DEFAULT);
    
    // Gunakan mysqli_query agar kita bisa cek error jika perlu
    $update = mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id_user = $id");

    if ($update) {
        echo json_encode(['success' => true, 'message' => 'Password berhasil direset ke: ukk-paket4']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Password gagal direset: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
}
?>

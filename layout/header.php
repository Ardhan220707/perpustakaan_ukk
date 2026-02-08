<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Base Styles -->
    <link rel="stylesheet" href="assets/css/base.css">
    
    <!-- Module Specific Styles -->
    <?php 
    $f = isset($_GET['f']) ? $_GET['f'] : '';
    if ($f == 'admin') {
        echo '<link rel="stylesheet" href="assets/css/admin.css">';
    } elseif ($f == 'user') {
        echo '<link rel="stylesheet" href="assets/css/user.css">';
    } elseif ($f == 'auth') {
        echo '<link rel="stylesheet" href="assets/css/auth.css">';
    }
    ?>
</head>
<body>

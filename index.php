<?php
require_once 'config/koneksi.php';
require_once 'config/helper.php';
require_once 'auth/auth_check.php';

// dapatkan f (folder) di url dengan default auht
$f = isset($_GET['f']) ? $_GET['f'] : 'auth';
$m = isset($_GET['m']) ? $_GET['m'] : 'login';

$file = $f . '/' . $m . '.php';

if(file_exists($file)) {
    $allowed_folder = ['auth', 'user', 'admin'];
    if(in_array($f, $allowed_folder)) {
        check_access($f);
        require_once $file;
    } else {
        echo "404 forbiden folder";
    }
} else {
    echo "cannot found " . htmlspecialchars($file);
}

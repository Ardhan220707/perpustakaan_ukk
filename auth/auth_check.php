<?php
function check_access($folder) {
    // jika di folder auth maka di return, jika tidak akan di tolak
    if($folder === 'auth'){
        return;
    }

    // cek apakah sudah login, jika tidak true makan dilempar ke login
    if(!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: index.php?f=auth&m=login");
    }

    $user_role = $_SESSION['user']['role'];
    if($folder !== $user_role) {
        $redirect = ($user_role === 'admin') ? 'admin&m=dashboard/index' : 'user&m=dashboard';
        header("Location: index.php?f=" . $redirect);
        exit;
    }

}

?>
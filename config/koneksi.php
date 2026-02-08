<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$db = "ukk_peminjaman_buku";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn) {
    die("koneksi database gaga: " . mysqli_connect_error());
}


session_start();

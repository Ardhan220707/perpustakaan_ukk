<?php
require_once 'config/koneksi.php';
$result = mysqli_query($conn, "SHOW TABLES");
echo "Tables in DB:\n";
while($row = mysqli_fetch_row($result)) {
    echo "- " . $row[0] . "\n";
}

$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(*) as c FROM buku"));
echo "Books count: " . $count['c'] . "\n";
?>

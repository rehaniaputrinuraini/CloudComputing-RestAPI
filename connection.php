<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "db_cloudpnm";

$connect = mysqli_connect($host, $user, $pass, $db);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jika berhasil, tidak perlu menampilkan pesan apapun
?>
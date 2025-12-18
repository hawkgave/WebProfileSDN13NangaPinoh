<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sdn13_nangapinoh";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

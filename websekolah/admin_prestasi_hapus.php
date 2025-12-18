<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Ambil data untuk hapus foto
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM prestasi WHERE id=$id"));

// Hapus foto fisik
if(file_exists($data['foto'])){
    unlink($data['foto']);
}

// Hapus dari database
mysqli_query($koneksi, "DELETE FROM prestasi WHERE id=$id");

header("Location: admin_prestasi.php");
exit;
?>

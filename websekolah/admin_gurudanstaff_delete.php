<?php 
include 'koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// Hapus data
mysqli_query($koneksi, "DELETE FROM guru_staff WHERE id='$id'");

// Kembali ke halaman admin
header("Location: admin_gurudanstaff.php");
exit;
?>

<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT gambar FROM kegiatan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// hapus file gambar
if (file_exists("uploads/kegiatan/" . $data['gambar'])) {
    unlink("uploads/kegiatan/" . $data['gambar']);
}

// hapus dari database
$delete = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");

if ($delete) {
    echo "<script>alert('Kegiatan berhasil dihapus!'); window.location='admin_kegiatan.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!');</script>";
}
?>
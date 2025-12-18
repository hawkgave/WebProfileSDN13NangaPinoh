<?php
include 'koneksi.php';
session_start();

// Cek login admin
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Validasi parameter id
if(!isset($_GET['id'])){
    header("Location: admin_pengumuman.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Cek apakah data ada
$cek = mysqli_query($koneksi, "SELECT * FROM pengumuman WHERE id='$id'");
$data = mysqli_fetch_assoc($cek);

if(!$data){
    header("Location: admin_pengumuman.php");
    exit();
}

// Hapus pengumuman
mysqli_query($koneksi, "DELETE FROM pengumuman WHERE id='$id'");

// Kembali ke halaman admin
header("Location: admin_pengumuman.php");
exit();

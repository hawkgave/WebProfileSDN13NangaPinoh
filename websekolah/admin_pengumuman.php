<?php 
include 'koneksi.php'; 
session_start();

// Cek login admin
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Pengumuman</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #F3F2EC;
    color: #222;
}

/* ===== HEADER ===== */
header {
    position: sticky;
    top: 0;
    background: #E62727;
    color: #fff;
    padding: 10px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
    z-index: 1000;
}

/* ===== NAVBAR ===== */
nav ul {
    list-style: none;
    display: flex;
    align-items: center;
}

nav ul li {
    margin: 0 10px;
    position: relative;
}

nav ul li a {
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    display: block;
}

nav ul li a:hover {
    background: white;
    color: #E62727;
    border-radius: 4px;
}

.dropdown-content {
    display: none;
    position: absolute;
    background: #E62727;
    min-width: 180px;
    top: 100%;
    left: 0;
    border-radius: 0 0 8px 8px;
}

.dropdown-content li a {
    padding: 10px 16px;
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* ===== HERO ===== */
.hero {
    /* position: relative; */
    width: 100%;
    /* height: 420px; */
    /* overflow: hidden; */
    margin: 0;
    padding: 0;
}

.hero-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    /* object-position: center; */
}


.hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 40%;
    background: linear-gradient(to top, #F3F2EC 0%, rgba(243, 242, 236, 0.9) 50%, rgba(243, 242, 236, 0) 100%);
    z-index: 1;
}


.hero-title {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: #1E93AB;
    font-size: 40px;
    font-weight: 900;
    /* text-shadow: 0px 3px 10px rgba(0, 0, 0, 0.5); */
    text-align: center;
    z-index: 2;
}

/* ===== KONTEN ===== */
.container {
    width: 90%;
    margin: 40px auto;
}

.title {
    text-align: center;
    font-size: 28px;
    color: #1E93AB;
    font-weight: 700;
    margin-bottom: 20px;
}

/* Tombol tambah */
.add-btn {
    display: block;
    width: fit-content;
    margin: 60px auto 20px;
    background: #1E93AB;
    color: white;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.add-btn:hover {
    background: #176f80;
}

/* ===== TABEL ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
}

table th {
    background: #1E93AB;
    color: white;
    padding: 12px;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
    text-align: center;
}

/* Badge pin */
.pin {
    background: #E62727;
    color: white;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 12px;
}

/* Tombol aksi */
.action-btn {
    padding: 6px 12px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.edit { background: #E6A400; }
.edit:hover { background: #b38200; }

.delete { background: #E62727; }
.delete:hover { background: #b31b1b; }

/* ===== FOOTER ===== */
footer {
    background-color: #E62727;
    color: white;
    display: flex;
    justify-content: space-between;
    padding: 20px 60px;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}
</style>
</head>

<body>

<header>
    <div style="display:flex; align-items:center; gap:15px;">
        <img src="image/logo.png" style="width:55px; border-radius:5px;">
        <div>
            <h1 style="margin:0;">SD NEGERI 13</h1>
            <p style="margin:0;">Nanga Pinoh</p>
        </div>
    </div>

    <nav>
        <ul class="navbar">
            <li><a href="admin_beranda.php">Beranda</a></li>

            <li class="dropdown">
                <a href="#" class="dropbtn">Profil ⏷</a>
                <ul class="dropdown-content">
                    <li><a href="admin_sejarah.php">Sejarah Sekolah</a></li>
                    <li><a href="admin_gurudanstaff.php">Guru & Staff</a></li>
                </ul>
            </li>

            <li><a href="admin_prestasi.php">Prestasi</a></li>
            <li><a href="admin_kegiatan.php">Kegiatan Terbaru</a></li>
            <li><a href="admin_informasi.php">Informasi</a></li>
            <li><a href="admin.php">Admin</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <img src="image/sekolahdepan.jpg" class="hero-img">
    <h2 class="hero-title"><strong>Kelola Pengumuman</strong></h2>
</section>

<div class="container">

    <a href="admin_pengumuman_tambah.php" class="add-btn">+ Tambah Pengumuman</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Pin</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM pengumuman ORDER BY pinned DESC, tanggal DESC");
        while($row = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['judul']; ?></td>
            <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
            <td>
                <?= $row['pinned']=='1' ? '<span class="pin">PINNED</span>' : '-' ?>
            </td>
            <td>
                <a href="admin_pengumuman_edit.php?id=<?= $row['id']; ?>" class="action-btn edit">Edit</a>
                <a href="admin_pengumuman_hapus.php?id=<?= $row['id']; ?>"
                    onclick="return confirm('Hapus pengumuman ini?')"
                    class="action-btn delete">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

<footer>
    <div>
        <h3>SD NEGERI 13 NANGA PINOH</h3>
        <p>Jl. Pendidikan, Nanga Pinoh<br>Kalimantan Barat</p>
    </div>
    <div style="text-align:right;">
        <p>Email: sdn13nangapinoh@gmail.com</p>
        <p>Telp: 0856 7987 765</p>
    </div>
</footer>

</body>
</html>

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
<title>Admin - Kegiatan Terbaru</title>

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

/* === HERO SECTION DENGAN GRADIENT DAN TEKS TERLIHAT === */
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

/* ==== NAVBAR STYLE ==== */
nav {
    background-color: #E62727;
    padding: 10px 0;
}

nav ul {
    list-style: none;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    padding: 0;
}

nav ul li {
    position: relative;
        margin: 0 10px;
}

/* Link utama */
nav ul li a {
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    display: block;
    font-weight: 500;
    transition: background-color 0.3s;
}

nav ul li a:hover {
    background-color: white;
    color:#E62727;
    border-radius: 4px;
}

/* ==== DROPDOWN ==== */
nav ul li .dropdown-content {
    display: none;
    position: absolute;
    background-color: #E62727;
    min-width: 180px;
    top: 100%;
    left: 0;
    z-index: 1000;
    border-radius: 0 0 8px 8px;
}

nav ul li .dropdown-content li a {
    padding: 10px 16px;
    white-space: nowrap;
}

nav ul li:hover .dropdown-content {
    display: block;
}


@media (max-width: 768px) {
    nav ul {
    flex-direction: column;
    }
}

/* Konten utama */
.container {
    width: 90%;
    margin: 40px auto;
}

.title {
    text-align: center;
    font-size: 28px;
    color: #1E93AB;
    margin-bottom: 20px;
    font-weight: 700;
}

/* Tombol tambah */
.add-btn {
    display: block;
    width: fit-content;
    background: #1E93AB;
    margin: 20px auto;
    padding: 12px 20px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-weight: bold;
    margin-top: 60px;
}

.add-btn:hover {
    background: #176f80;
}

/* Tabel */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
}

table th {
    background: #1E93AB;
    color: white;
    padding: 12px;
    text-align: center;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
    text-align: center;
}

table img {
    width: 80px;
    height: 55px;
    object-fit: cover;
    border-radius: 5px;
}

.action-btn {
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}

.edit { background: #E6A400; }
.edit:hover { background: #b38200; }

.delete { background: #E62727; }
.delete:hover { background: #b31b1b; }

/* === FOOTER === */
footer {
    background-color: #E62727;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 60px;
    margin: 0;
    width: 100%;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

footer div {
    flex: 1 1 250px;
    margin: 10px;
}

footer h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

footer p {
    font-size: 14px;
    line-height: 1.6;
}

footer a {
    color: #fff;
    text-decoration: none;
}

footer a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<header>
    <div style="display:flex; align-items:center; gap:15px;">
        <img src="image/logo.png" style="width:55px; border-radius:5px;">
        <div>
            <h1 style="margin:0; font-size:22px;">SD NEGERI 13</h1>
            <p style="margin:0; font-size:14px;">Nanga Pinoh</p>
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
    <img src="image/sekolahdepan.jpg" alt="Gedung Sekolah" class="hero-img">
    <h2 class="hero-title"><strong>Kelola Kegiatan Terbaru</strong></h2>
</section>

<div class="container">

    <a href="admin_kegiatan_tambah.php" class="add-btn">+ Tambah Kegiatan</a>

    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC");

        while ($row = mysqli_fetch_assoc($query)) :
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><img src="uploads/kegiatan/<?= $row['gambar']; ?>"></td>
            <td><?= $row['judul']; ?></td>
            <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
            
            <td>
                <a href="admin_kegiatan_edit.php?id=<?= $row['id']; ?>" class="action-btn edit">Edit</a>
                <a href="admin_kegiatan_hapus.php?id=<?= $row['id']; ?>" 
                    onclick="return confirm('Hapus kegiatan ini?')" 
                    class="action-btn delete">Hapus</a>
            </td>
        </tr>

        <?php endwhile; ?>
    </table>

</div>
<footer>
    <!-- Bagian Kiri: Logo + Nama Sekolah -->
    <div style="display: flex; align-items: center; gap: 15px;">
        <img src="image/logo.png" alt="Logo Sekolah" style="width: 60px; height: 60px; border-radius: 5px;">
        <div>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700;">SD NEGERI 13 NANGA PINOH</h3>
            <p style="margin: 4px 0 0 0; font-size: 14px;">Jl. Pendidikan, Kel. Nanga Pinoh, Kec. Nanga Pinoh,<br>
                Kab. Melawi, Kalimantan Barat 78712</p>
        </div>
    </div>

    <!-- Bagian Kanan: Kontak -->
    <div style="text-align: right;">
        <h3 style="margin: 0 0 5px 0; font-size: 18px;">Kontak</h3>
        <p style="margin: 2px 0;">Email: <a href="mailto:sdn13nangapinoh@gmail.com" style="color: #ffebee; text-decoration: none;">sdn13nangapinoh@gmail.com</a></p>
        <p style="margin: 2px 0;">Telepon: +62 856 7987 765</p>
    </div>
</footer>
</body>
</html>

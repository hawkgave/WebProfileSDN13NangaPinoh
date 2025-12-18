<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['simpan'])){
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi     = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal = date('Y-m-d');
    $pinned  = isset($_POST['pinned']) ? '1' : '0';

    mysqli_query($koneksi, "
        INSERT INTO pengumuman (judul, isi, tanggal, pinned)
        VALUES ('$judul','$isi','$tanggal','$pinned')
    ");

    header("Location: admin_pengumuman.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pengumuman</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    background:#F3F2EC;
    font-family:'Poppins',sans-serif;
}
.container{
    max-width:700px;
    background:#fff;
    margin:140px auto 60px;
    padding:40px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
h2{
    color:#1E93AB;
    margin-bottom:20px;
    text-align:center;
}
label{
    font-weight:600;
}
input[type=text], textarea{
    width:100%;
    padding:12px;
    margin:10px 0 20px;
    border-radius:8px;
    border:1px solid #ccc;
}
textarea{
    min-height:180px;
}
.btn{
    background:#1E93AB;
    color:#fff;
    border:none;
    padding:12px 22px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}
.btn:hover{
    background:#176f80;
}
.back{
    margin-left:10px;
    text-decoration:none;
    color:#E62727;
    font-weight:600;
}
</style>
</head>
<body>

<div class="container">
    <h2>Tambah Pengumuman</h2>

    <form method="post">
        <label>Judul Pengumuman</label>
        <input type="text" name="judul" required>

        <label>Isi Pengumuman</label>
        <textarea name="isi" required></textarea>

        <label>
            <input type="checkbox" name="pinned"> Jadikan Pengumuman Penting (Pinned)
        </label>
        <br><br>

        <button type="submit" name="simpan" class="btn">Simpan</button>
        <a href="admin_pengumuman.php" class="back">Batal</a>
    </form>
</div>

</body>
</html>

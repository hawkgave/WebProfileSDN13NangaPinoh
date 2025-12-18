<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM pengumuman WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $judul  = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi    = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $pinned = isset($_POST['pinned']) ? '1' : '0';

    mysqli_query($koneksi,"
        UPDATE pengumuman 
        SET judul='$judul', isi='$isi', pinned='$pinned'
        WHERE id='$id'
    ");

    header("Location: admin_pengumuman.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengumuman</title>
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
    background:#E6A400;
    color:#fff;
    border:none;
    padding:12px 22px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}
.btn:hover{
    background:#b38200;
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
    <h2>Edit Pengumuman</h2>

    <form method="post">
        <label>Judul Pengumuman</label>
        <input type="text" name="judul" value="<?= $row['judul']; ?>" required>

        <label>Isi Pengumuman</label>
        <textarea name="isi" required><?= $row['isi']; ?></textarea>

        <label>
            <input type="checkbox" name="pinned" <?= $row['pinned']=='1'?'checked':''; ?>>
            Jadikan Pengumuman Penting (Pinned)
        </label>
        <br><br>

        <button type="submit" name="update" class="btn">Update</button>
        <a href="admin_pengumuman.php" class="back">Batal</a>
    </form>
</div>

</body>
</html>

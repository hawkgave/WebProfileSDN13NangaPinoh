<?php 
include 'koneksi.php';

if(!isset($_GET['id'])){
    header("Location: pengumuman.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM pengumuman WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    header("Location: pengumuman.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $data['judul']; ?> - Pengumuman</title>

<style>
body{
    background:#F3F2EC;
    font-family:'Poppins',sans-serif;
}

.detail-container{
    max-width:850px;
    margin:140px auto 60px;
    background:#fff;
    padding:40px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.detail-container h1{
    color:#E62727;
    margin-bottom:10px;
}

.meta{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:25px;
    font-size:14px;
    color:#666;
}

.badge-pin{
    background:#E62727;
    color:#fff;
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.isi{
    line-height:1.9;
    font-size:16px;
    color:#333;
}

.back-btn{
    display:inline-block;
    margin-top:35px;
    text-decoration:none;
    color:#fff;
    background:#E62727;
    padding:10px 20px;
    border-radius:8px;
    transition:0.3s;
}

.back-btn:hover{
    background:#c91f1f;
}
</style>
</head>

<body>

<div class="detail-container">

    <h1><?= $data['judul']; ?></h1>

    <div class="meta">
        <span>📅 <?= date('d F Y', strtotime($data['tanggal'])); ?></span>

        <?php if($data['pinned'] == '1'){ ?>
            <span class="badge-pin">PINNED</span>
        <?php } ?>
    </div>

    <div class="isi">
        <?= nl2br($data['isi']); ?>
    </div>

    <a href="pengumuman.php" class="back-btn">← Kembali ke Pengumuman</a>

</div>

</body>
</html>

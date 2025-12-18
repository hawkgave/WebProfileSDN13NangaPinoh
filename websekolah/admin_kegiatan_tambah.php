<?php 
include 'koneksi.php'; 
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){
    $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $admin_id   = $_SESSION['admin']['id'];

    // Upload Foto
    $fotoName = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $fotoPath = "";
    if($fotoName != ""){
        $ext = pathinfo($fotoName, PATHINFO_EXTENSION);
        $newName = "kegiatan_" . time() . "." . $ext;

        $fotoPath = "uploads/kegiatan/" . $newName;
        move_uploaded_file($tmp, $fotoPath);
    }

    // Query dengan kolom lengkap
    mysqli_query($koneksi, 
        "INSERT INTO kegiatan (judul, deskripsi, tanggal, foto, admin_id) 
         VALUES ('$judul', '$deskripsi', '$tanggal', '$fotoPath', '$admin_id')"
    );

    header("Location: admin_kegiatan.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kegiatan</title>
</head>
<body>

<h2>Tambah Kegiatan</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Judul Kegiatan:</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" rows="5" required></textarea><br><br>

    <label>Tanggal:</label><br>
    <input type="date" name="tanggal" required><br><br>

    <label>Upload Foto:</label><br>
    <input type="file" name="foto" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="admin_kegiatan.php">← Kembali</a>

</body>
</html>
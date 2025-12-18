<?php 
include 'koneksi.php'; 
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM prestasi WHERE id=$id"));

if(isset($_POST['submit'])){
    $judul = $_POST['judul'];

    // Jika admin upload foto baru
    if($_FILES['foto']['name'] != ""){

        // Hapus foto lama jika ada
        if(file_exists($data['foto'])){
            unlink($data['foto']);
        }

        // Upload foto baru
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $path = "uploads/prestasi/" . $foto;

        move_uploaded_file($tmp, $path);

    } else {
        // Tidak ganti foto → tetap gunakan foto lama
        $path = $data['foto'];
    }

    mysqli_query($koneksi, "UPDATE prestasi SET judul='$judul', foto='$path' WHERE id=$id");
    header("Location: admin_prestasi.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Prestasi</title>
</head>
<body>

<h2>Edit Prestasi</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Judul:</label><br>
    <input type="text" name="judul" value="<?= $data['judul'] ?>" required><br><br>

    <label>Foto Sekarang:</label><br>
    <img src="<?= $data['foto'] ?>" width="150"><br><br>

    <label>Ganti Foto (opsional):</label><br>
    <input type="file" name="foto"><br><br>

    <button name="submit">Update</button>
</form>

<br>
<a href="admin_prestasi.php">← Kembali</a>
</body>
</html>

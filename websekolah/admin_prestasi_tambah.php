<?php 
include 'koneksi.php'; 
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);

    // Validasi upload
    $fotoName = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if($fotoName != ""){
        // Rename file agar tidak bentrok
        $ext = pathinfo($fotoName, PATHINFO_EXTENSION);
        $newName = "prestasi_" . time() . "." . $ext;

        $path = "uploads/prestasi/" . $newName;

        move_uploaded_file($tmp, $path);

        mysqli_query($koneksi, 
            "INSERT INTO prestasi (judul, foto) VALUES ('$judul', '$path')"
        );
    }

    header("Location: admin_prestasi.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prestasi</title>
</head>
<body>

<h2>Tambah Prestasi</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Judul Prestasi:</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Upload Foto:</label><br>
    <input type="file" name="foto" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="admin_prestasi.php">← Kembali</a>

</body>
</html>

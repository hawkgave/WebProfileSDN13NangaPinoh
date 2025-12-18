<?php 
include 'koneksi.php';
session_start();

// CEK LOGIN ADMIN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ketika submit
if (isset($_POST['submit'])) {

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan  = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

    // Ambil info file
    $fotoName = $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];

    if ($fotoName != "") {

        // Ambil ekstensi
        $ext = pathinfo($fotoName, PATHINFO_EXTENSION);

        // Nama file baru
        $newName = "guru_" . time() . "." . $ext;

        // Lokasi penyimpanan
        $path = "uploads/gurudanstaff/" . $newName;

        // Pindahkan file
        move_uploaded_file($tmp, $path);

        // Simpan ke DB (simpan PATH langsung)
        mysqli_query($koneksi, 
            "INSERT INTO guru_staff (nama, jabatan, foto) 
VALUES ('$nama', '$jabatan', '$path')"
        );
    }

    echo "<script>alert('Data berhasil ditambahkan!'); window.location='admin_gurudanstaff.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Guru / Staff</title>

<style>
    body { font-family: Arial; padding: 20px; background: #f7f7f7; }
    .container {
        background: white;
        width: 450px;
        margin: auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px #ddd;
    }
    input[type="text"], input[type="file"] {
        width: 100%; padding: 10px; margin-top: 10px;
        border: 1px solid #ccc; border-radius: 5px;
    }
    button {
        background: #1E93AB;
        padding: 10px 20px;
        color: white; border: none;
        border-radius: 5px; margin-top: 15px;
        cursor: pointer;
    }
    button:hover { background: #167a8c; }
    img.preview {
        margin-top: 10px;
        width: 180px;
        border-radius: 8px;
        display: none;
    }
</style>

<script>
// PREVIEW GAMBAR
function previewImage(event) {
    const output = document.getElementById('preview');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.style.display = "block";
}
</script>

</head>
<body>

<div class="container">
    <h2>Tambah Guru / Staff</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <label>Nama:</label>
        <input type="text" name="nama" required>

        <label>Jabatan:</label>
        <input type="text" name="jabatan" required>

        <label>Foto:</label>
        <input type="file" name="foto" accept="image/*" onchange="previewImage(event)" required>

        <img id="preview" class="preview">

        <button type="submit" name="submit">Simpan</button>
    </form>

    <br>
    <a href="admin_gurudanstaff.php">← Kembali</a>
</div>

</body>
</html>

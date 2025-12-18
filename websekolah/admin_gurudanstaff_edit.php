<?php
include 'koneksi.php';
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID guru untuk diedit
$id = $_GET['id'];

// Ambil data lama
$query = mysqli_query($koneksi, "SELECT * FROM guru_staff WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $foto_lama = $data['foto']; // path lengkap

    // Cek apakah upload foto baru
    if (!empty($_FILES['foto']['name'])) {

        // Hapus foto lama jika ada
        if (!empty($foto_lama) && file_exists($foto_lama)) {
            unlink($foto_lama);
        }

        // Folder upload
        $folder = "uploads/gurudanstaff/";
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        // Rename file agar unik
        $nama_file = time() . "_" . basename($_FILES['foto']['name']);
        $path = $folder . $nama_file;

        // Upload file
        move_uploaded_file($_FILES['foto']['tmp_name'], $path);

        // Update data dengan foto baru (simpan path penuh)
        $update = mysqli_query($koneksi, "
            UPDATE guru_staff SET 
                nama='$nama', 
                jabatan='$jabatan',
                foto='$path'
            WHERE id='$id'
        ");

    } else {
        // Update tanpa ubah foto
        $update = mysqli_query($koneksi, "
            UPDATE guru_staff SET 
                nama='$nama', 
                jabatan='$jabatan'
            WHERE id='$id'
        ");
    }

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin_gurudanstaff.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Guru & Staff</title>

<style>
form {
    width: 350px;
    padding: 20px;
    border-radius: 8px;
    background: #f5f5f5;
}

input[type=text],
input[type=file] {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

button {
    padding: 10px 20px;
    background: #4CAF50;
    border: none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #45a049;
}
</style>

</head>
<body>

<h2>Edit Guru & Staff</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Lengkap:</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

    <label>Jabatan:</label>
    <input type="text" name="jabatan" value="<?= $data['jabatan']; ?>" required>

    <label>Foto Saat Ini:</label><br>

    <?php if (!empty($data['foto']) && file_exists($data['foto'])) { ?>
        <img src="<?= $data['foto']; ?>" width="150" style="margin-bottom:10px;"><br>
    <?php } else { ?>
        <p><i>Tidak ada foto</i></p>
    <?php } ?>

    <small>Kosongkan jika tidak ingin mengubah foto</small><br><br>

    <label>Upload Foto Baru:</label>
    <input type="file" name="foto">

    <button type="submit" name="submit">Update</button>

</form>

</body>
</html>

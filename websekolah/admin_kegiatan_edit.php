<?php 
include 'koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $isi_lengkap = $_POST['isi_lengkap'];
    $gambar_lama = $data['gambar'];

    // Jika ada upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {

        $nama_file = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = "uploads/kegiatan/" . $nama_file;

        // hapus foto lama
        if (file_exists("uploads/kegiatan/" . $gambar_lama)) {
            unlink("uploads/kegiatan/" . $gambar_lama);
        }

        move_uploaded_file($tmp, $folder);

        $update = mysqli_query($koneksi, "
            UPDATE kegiatan SET 
                judul='$judul',
                deskripsi='$deskripsi',
                tanggal='$tanggal',
                isi_lengkap='$isi_lengkap',
                gambar='$nama_file'
            WHERE id='$id'
        ");

    } else {

        // update tanpa gambar
        $update = mysqli_query($koneksi, "
            UPDATE kegiatan SET 
                judul='$judul',
                deskripsi='$deskripsi',
                tanggal='$tanggal',
                isi_lengkap='$isi_lengkap'
            WHERE id='$id'
        ");
    }

    if ($update) {
        echo "<script>alert('Data kegiatan diperbarui!'); window.location='admin_kegiatan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kegiatan</title>
</head>
<body>

<h2>Edit Kegiatan</h2>

<form method="POST" enctype="multipart/form-data">

    Judul:<br>
    <input type="text" name="judul" value="<?= $data['judul']; ?>" required><br><br>

    Deskripsi Singkat:<br>
    <textarea name="deskripsi" required><?= $data['deskripsi']; ?></textarea><br><br>

    Isi Lengkap:<br>
    <textarea name="isi_lengkap" required><?= $data['isi_lengkap']; ?></textarea><br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required><br><br>

    Gambar Saat Ini:<br>
    <img src="uploads/kegiatan/<?= $data['gambar']; ?>" width="150"><br><br>

    Upload Gambar Baru (opsional):<br>
    <input type="file" name="gambar"><br><br>

    <button type="submit" name="submit">Update</button>

</form>

</body>
</html>

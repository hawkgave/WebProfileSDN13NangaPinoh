<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD Negeri 13 Nanga Pinoh - Kegiatan</title>
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    
}

body {
    background-color: #F3F2EC;
    color: #222;
    opacity: 0;
    transition: opacity 0.5s ease;

}

body.fade-in {
    opacity: 1;
}

main, section {
    margin-top: 100px; 
}


/* === HEADER & NAVBAR === */
header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background-color: #E62727;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 50px;
    margin: 0;
    width: 100%; 
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
}

header h1 {
    margin: 5px 0;
    font-size: 22px;
    letter-spacing: 1px;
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

/* batas header */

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

/* === SECTION: Kegiatan Terbaru === */
.kegiatan-section {
    padding: 50px;
    margin-top: 50px;
}

.kegiatan-title {
    text-align: center;
    font-size: 30px;
    color: #1E93AB;
    margin-bottom: 30px;
    font-weight: 700;
}


.kegiatan-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}


.kegiatan-card {
    width: 300px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    overflow: hidden;
    transition: transform 0.3s;
}

.kegiatan-card:hover {
    transform: translateY(-8px);
}

/* Gambar card */
.kegiatan-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Judul & tanggal */
.kegiatan-card-content {
    padding: 15px;
}

.kegiatan-card-content h3 {
    font-size: 18px;
    margin-bottom: 8px;
    color: #1E93AB;
}

.kegiatan-card-content p {
    font-size: 14px;
    color: #444;
    margin-bottom: 5px;
}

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
<body>
<header>
    <!-- Bagian kiri: logo + nama sekolah -->
    <div style="display: flex; align-items: center; gap: 15px;">
        <img src="image/logo.png" alt="Logo Sekolah" style="width: 55px; height: 55px; border-radius: 5px;">
        <div>
            <h1 style="margin: 0; font-size: 22px; font-weight: 700;">SD NEGERI 13</h1>
            <p style="margin: 0; font-size: 14px;">Nanga Pinoh</p>
        </div>
    </div>

    <!-- Bagian kanan: menu navigasi -->
    <nav>
        <ul class="navbar">
            <li><a href="beranda.php">Beranda</a></li>

            <li class="dropdown">
                <a href="#" class="dropbtn">Profil ⏷</a>
                <ul class="dropdown-content">
                    <li><a href="sejarah.php">Sejarah Sekolah</a></li>
                    <li><a href="gurudanstaff.php">Guru & Staff</a></li>
                </ul>
            </li>

            <li><a href="prestasi.php">Prestasi</a></li>
            <li><a href="kegiatan.php">Kegiatan Terbaru</a></li>
            <li><a href="pengumuman.php">Pengumuman</a></li>
            <li><a href="informasi.php">Informasi</a></li>
            <li><a href="login.php" class="btn-login">Log in</a></li>
        </ul>
    </nav>

</header>


<section class="hero">
    <img src="image/sekolahdepan.jpg" alt="Gedung Sekolah" class="hero-img">
    <h2 class="hero-title"><strong>Kegiatan Terbaru</strong></h2>
</section>

<section class="kegiatan-section">
    <div class="kegiatan-container">

        <?php
        // QUERY AMBIL DATA KEGIATAN
        $query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC");

        while ($row = mysqli_fetch_assoc($query)) :
        ?>

        <a class="kegiatan-card" 
            href="detail_kegiatan.php?id=<?php echo $row['id']; ?>" 
            style="text-decoration:none; color:inherit;">
    
            <img src="uploads/kegiatan/<?php echo $row['gambar']; ?>" alt="Gambar Kegiatan">

            <div class="kegiatan-card-content">
                <h3><?php echo $row['judul']; ?></h3>
                <p><?php echo date('d M Y', strtotime($row['tanggal'])); ?></p>
                <p><?php echo $row['deskripsi']; ?></p>
            </div>

        </a>


        <?php endwhile; ?>

    </div>
</section>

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

<script>

window.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("fade-in");
});


document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', e => {
        const target = link.getAttribute('href');
    
        if (target && !target.startsWith('#') && !link.target) {
            e.preventDefault();
            document.body.style.opacity = 0;
            setTimeout(() => {
                window.location.href = target;
            }, 500); 
        }
    });
});
</script>

</body>
</html>
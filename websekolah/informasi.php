<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD Negeri 13 Nanga Pinoh - Informasi</title>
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
    margin-top: 100px; /* sesuaikan tinggi header */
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

/* Opsional: responsif */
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
    /* object-position: center; */
}

/* Gradasi bawah yang lebih lembut dan tinggi agar tidak terpotong */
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

/* Teks judul diperjelas dan diberi bayangan agar kontras */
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

.school-info {
    max-width: 1500px;
    margin: 80px auto;
    padding: 40px;
    background-color: #f8f9fa;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    display: flex;
    justify-content: space-between;
    gap: 50px;
    align-items: flex-start;
    flex-wrap: nowrap;
}

.info-grid {
    flex: 1 1 45%;
    display: flex;
    /* grid-template-columns: 1fr 1fr; */
    flex-direction: column;
    gap: 12px;
    line-height: 1.6;
    margin-top: 50px;
}

.info-grid div {
    font-size: 15px;
    color: #333;
}

.info-grid strong {
    width: 200px;
    display: inline-block;
    color: #E62727; 
}

.informasi-kanan {
    flex: 1 1 55%;
    background-color: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.informasi-kanan h3 {
    text-align: center;
    color: #E62727;
    margin-bottom: 15px;
    font-size: 25px;
}

.informasi-kanan iframe {
    width: 100%;
    height: 450px;
    border: none;
    border-radius: 8px;
}

/* Responsif untuk HP */
@media (max-width: 768px) {
    .school-info {
    flex-direction: column;
    flex-wrap: wrap;
    }

    .info-grid, .informasi-kanan {
    flex: 1 1 100%;
    }
    .informasi-kanan iframe {
    height: 400px;
    }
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
    <h2 class="hero-title"><strong>Informasi Sekolah</strong></h2>
</section>

<section class="school-info">
    <!-- <h3>Informasi Sekolah</h3> -->
    <div class="info-grid">
        <div><strong>Nama Sekolah:</strong> SD Negeri 13</div>
        <div><strong>NPSN:</strong> 12345678</div>
        <div><strong>Akreditasi:</strong> A</div>
        <div><strong>Kurikulum:</strong> Merdeka Belajar</div>
        <div><strong>Alamat:</strong> Jl. Pendidikan No. 45</div>
        <div><strong>Desa/Kelurahan:</strong> Sukamaju</div>
        <div><strong>Kecamatan:</strong> Cendana</div>
        <div><strong>Kab./Kota:</strong> Bandung</div>
        <div><strong>Provinsi:</strong> Jawa Barat</div>
        <div><strong>Status Sekolah:</strong> Negeri</div>
        <div><strong>Bentuk Pendidikan:</strong> Sekolah Dasar (SD)</div>
        <div><strong>Jenjang Pendidikan:</strong> Dasar</div>
    </div>

    <div class="informasi-kanan">
        <h3>Kritik & Saran</h3>
    <!-- Ganti LINK FORM di bawah ini dengan link GForms embed milik sekolah -->
        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScZQPIGQ03CxUfgDIn8elk_t9Sc79CtXL0pBK95X_88VEGmvQ/viewform?usp=sharing&ouid=108970411733684085317" allowfullscreen></iframe>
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
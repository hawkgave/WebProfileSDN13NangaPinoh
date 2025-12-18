<!-- <?php include 'koneksi.php'; ?> -->
<?php 
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SD Negeri 13 Nanga Pinoh - Beranda</title>
<style>
/* === RESET & GLOBAL === */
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


/* === HERO IMAGE === */
.hero {
    width: 100%; /* viewport width = layar penuh */
    margin: 0;
    padding: 0;
}

.hero-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover; /* biar proporsinya tetap bagus */
}


/* === SECTION: ABOUT === */
section {
    padding: 40px 10%;
    /* background-color: #fff; */
    margin-bottom: 20px;
    border-radius: 10px;
}

section h2 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #E62727;
}

.about, .vision {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.about img, .vision img {
    width: 45%;
    border-radius: 10px;
}

.about .text, .vision .text {
    width: 50%;
    text-align: justify;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .about img, .vision img, .about .text, .vision .text {
    width: 100%;
    }
}

/* === SECTION: NILAI SEKOLAH === */
.nilai {
    text-align: center;
    margin-top: 30px;
}

.nilai p {
    margin: 10px 0;
    line-height: 1.6;
}

.stats {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 60px;
    padding: 50px 0;
    text-align: center;
    border-radius: 10px;
}

.stat-item {
    color: #1E93AB;
    font-family: 'Poppins', sans-serif;
}

.stat-item h2 {
    color: #1E93AB;
    font-size: 48px;
    margin: 0;
    font-weight: 700;
}


.stat-item p {
    font-size: 20px;
    margin-top: 6px;
    color: #1E93AB;
}



/* === SECTION: BERITA TERKINI === */
.news {
    padding: 40px 10%;
    /* background-color: #fff; */
    border-radius: 10px;
    margin-top: 30px;
}

.news h2 {
    color: #E62727;
    margin-bottom: 20px;
    text-align: center;
}

.news-container {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
}

.news-item {
    /* background-color: #f9f9f9; */
    border-radius: 10px;
    overflow: hidden;
    width: 300px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

.news-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.news-item .content {
    padding: 15px;
}

.news-item h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.news-item p {
    font-size: 14px;
    color: #555;
}

.news-item a {
    display: inline-block;
    margin-top: 10px;
    color: #E62727;
    text-decoration: none;
    font-weight: 600;
}

.news-item a:hover {
    text-decoration: underline;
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
</head>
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
</section>

<section class="about">
    <div class="text">
        <h2>Tentang SD N 13 Nanga Pinoh</h2>
        <p>SD Negeri 13 Nanga Pinoh didirikan pada tanggal 1 Januari 1979 oleh Pemerintah Kabupaten Sintang. 
            Pada awal berdirinya, sekolah ini berstatus sebagai SD Inpres. 
            Selanjutnya, pada tahun 1984, sekolah mengalami perubahan status dan nama menjadi Sekolah Dasar Negeri 24 Nanga Pinoh. 
            Seiring dengan adanya kebijakan perubahan nomenklatur sekolah dasar di Kabupaten Melawi, 
            berdasarkan Surat Keputusan Nomor 420/29/Capdis-NP/2010, nama sekolah kembali berubah menjadi SD Negeri 13 Nanga Pinoh,
            Kabupaten Melawi, yang digunakan hingga saat ini.</p>
    </div>
    <img src="image/sekolah tentang.jpg" alt="Tentang Sekolah">
</section>

<section class="vision">
    <img src="image/sekolah visi misi.jpg" alt="Visi dan Misi">
    <div class="text">
        <h2>Visi & Misi</h2>
        <p><strong>Visi: </strong>Merwujudkan Peserta Didik Berakhlak Mulia, Kreatif dan Inovatif</p>
        <p><strong>Misi </strong>
        dirancang sebagai langkah strategis untuk mewujudkan visi melalui implementasi Pembelajaran Mendalam yang berkelanjutan berdasarkan uraian sebagai berikut :<br> 
        1. Menyelenggarakan pembelajaran berkesadaran yang mengembangkan kemampuan anak untuk memahami proses belajarnya melalui refleksi sederhana, pertanyaan terbuka, dan aktivitas yang mendorong kesadaran diri sesuai tahap perkembangan kognitif mereka. <br>
        2. Menciptakan pembelajaran bermakna dengan mengaitkan setiap pengalaman belajar dengan kehidupan nyata anak dan lingkungan terdekat, membangun kemitraan aktif dengan keluarga dan masyarakat untuk menciptakan kontinuitas pembelajaran yang autentik. <br>
        3. Memastikan pembelajaran menggembirakan melalui penciptaan suasana belajar yang positif, aman, dan menyenangkan, dimana kegembiraan menjadi kondisi emosional yang mendukung optimal learning dan perkembangan holistik anak. <br>
        4. Mengembangkan delapan dimensi profil lulusan secara terintegrasi melalui berbagai pengalaman belajar yang memungkinkan anak mengalami dan mengaplikasikan berbagai kompetensi secara bersamaan dalam konteks yang bermakna. <br>
        5. Membangun ekosistem pembelajaran yang mendukung implementasi PM melalui pengembangan kapasitas guru, optimalisasi lingkungan pembelajaran, penguatan kemitraan dengan stakeholder, dan pemanfaatan teknologi yang tepat untuk anak usia dini. <br>
        6. Melestarikan nilai-nilai budaya lokal dalam pembelajaran sebagai upaya membangun identitas dan kebanggaan terhadap warisan Nusantara sambil mengembangkan kesadaran global dan apresiasi terhadap keberagaman. <br>
        7. Mengintegrasikan pembelajaran Koding dan Kecerdasan Artifisial (KKA) untuk mengasah kemampuan berpikir komputasional, kreativitas, dan literasi digital sejak dini
        </p>

    </div>
</section>

<section class="nilai">
    <h2>Nilai - Nilai Sekolah</h2>
    <p>Berakhlak Mulia, Disiplin dan Tanggung Jawab, Mandiri, Gotong Royong, Kreatif dan Inovatif, Cinta Lingkungan, Nasionalis dan Cinta Tanah Air</p>

    <section class="stats" id="stats-section">
        <div class="stat-item">
            <p>Siswa</p>
            <h2 id="students" class="count">0</h2>
        </div>
        <div class="stat-item">
            <p>Tahun</p>
            <h2 id="years" class="count">0</h2>
        </div>
        <div class="stat-item">
            <p>Karyawan</p>
            <h2 id="staff" class="count">0</h2>
        </div>
    </section>

</section>

<section class="news">
    <h2>Berita Terkini</h2>
    <div class="news-container">
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <div class="news-item">
                <img src="uploads/kegiatan/<?php echo $row['gambar']; ?> " alt="Gambar Kegiatan">

                <div class="content">
                    <h3><?php echo $row['judul']; ?></h3>
                    <p><?php echo substr($row['deskripsi'], 0, 80); ?>...</p>
                    <a href="detail_kegiatan.php?id=<?php echo $row['id']; ?>">Baca Lebih</a>
                </div>
            </div>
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
// --- SCRIPT INTERAKTIF TAMBAHAN (misalnya auto-year) ---
// document.querySelectorAll(".nilai-stats div:nth-child(2) h3")[0].innerText = new Date().getFullYear();
function animateValue(id, start, end, duration) {
    let obj = document.getElementById(id);
    let startTime = null;

    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        obj.textContent = Math.floor(progress * (end - start) + start);
        if (progress < 1) window.requestAnimationFrame(step);
    }

    window.requestAnimationFrame(step);
}

// Jalankan animasi saat halaman dimuat
let hasAnimated = false;
window.addEventListener("scroll", function() {
    const statsSection = document.getElementById("stats-section");
    const sectionPos = statsSection.getBoundingClientRect().top;
    const screenPos = window.innerHeight / 1.3; // trigger lebih awal

    if (sectionPos < screenPos && !hasAnimated) {
        animateValue("students", 0, 327, 2000);
        animateValue("years", 1979, 2025, 2000);
        animateValue("staff", 0, 25, 2000);
        hasAnimated = true; 
    }
});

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

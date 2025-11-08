<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Art & Design 101 | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
    scroll-behavior: smooth;
}
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top right, #1a1a1a, #0d0d0d);
    color: #fff;
    overflow-x: hidden;
}

/* HEADER */
header {
    background: rgba(20, 20, 20, 0.9);
    padding: 15px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 100;
    backdrop-filter: blur(8px);
    border-bottom: 1px solid #222;
}
header .logo {
    color: #ffce46;
    font-weight: 700;
    font-size: 22px;
    text-shadow: 0 0 8px rgba(255,206,70,0.4);
}
header nav a {
    margin: 0 15px;
    color: #ccc;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
header nav a:hover, header nav a.active {
    color: #ffce46;
}

/* HERO */
.hero {
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(20,20,20,0.9)),
                url('../assets/art_header.jpg') center/cover no-repeat;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: "";
    position: absolute;
    top: -100px;
    left: -100px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(255,206,70,0.2), transparent 60%);
    filter: blur(80px);
}
.hero::after {
    content: "";
    position: absolute;
    bottom: -100px; right: -150px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(144,70,255,0.25), transparent 70%);
    filter: blur(120px);
}
.hero h1 {
    font-size: 3rem;
    color: #ffce46;
    text-shadow: 0 0 15px rgba(255,206,70,0.4);
    margin-bottom: 10px;
}
.hero p {
    max-width: 650px;
    font-size: 1.1rem;
    color: #ddd;
    margin-bottom: 30px;
    line-height: 1.6;
}
.hero a {
    display: inline-block;
    background: linear-gradient(90deg, #ffce46, #ffd86a);
    color: #111;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(255, 206, 70, 0.3);
}
.hero a:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255, 206, 70, 0.5);
}

/* SECTION */
section {
    padding: 120px 80px;
    max-width: 1100px;
    margin: auto;
}
.section {
    display: flex;
    align-items: center; /* ✅ memastikan teks sejajar vertikal dengan gambar */
    justify-content: space-between;
    margin-bottom: 100px;
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s ease-out;
    min-height: 350px; /* ✅ tinggi seragam agar semua bagian sejajar */
}
.section.show {
    opacity: 1;
    transform: translateY(0);
}
.section:nth-child(even) {
    flex-direction: row-reverse;
}

/* GAMBAR */
.section img {
    width: 450px;
    height: 300px;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 10px 25px rgba(255,206,70,0.2);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.section img:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 40px rgba(255,206,70,0.3);
}

/* TEKS */
.section .text {
    max-width: 500px;
}
.section h2 {
    color: #ffce46;
    margin-bottom: 10px;
    font-size: 1.6rem;
}
.section p {
    color: #ccc;
    line-height: 1.7;
}

/* FOOTER */
footer {
    background: #111;
    text-align: center;
    padding: 25px;
    color: #888;
    margin-top: 60px;
}

/* ANIMATION */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
<header>
    <div class="logo">🎨 EduArt</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="art_design.php"  class="active">Art & Design 101</a>
        <a href="gallery.php">Virtual Gallery</a>
        <a href="media_learning.php">Media Learning</a>
        <a href="play_create.php">Play & Create</a>
        <a href="artists.php">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<!-- HERO -->
<div class="hero">
    <h1>Art & Design 101</h1>
    <p>Temukan keindahan di balik garis, warna, dan komposisi — dasar seni rupa untuk setiap kreator digital.</p>
    <a href="#materi">Mulai Eksplorasi 🎨</a>
</div>

<!-- MATERI -->
<section id="materi">
    <div class="section">
        <div class="text">
            <h2>🎨 Prinsip Dasar Seni Rupa</h2>
            <p>Pahami elemen visual seperti garis, bentuk, tekstur, dan warna. Setiap goresan memiliki makna dan komposisi menciptakan harmoni visual yang indah.</p>
        </div>
        <img src="../image/art1.jpeg" alt="Prinsip Seni">
    </div>

    <div class="section">
        <div class="text">
            <h2>🧭 Komposisi & Keseimbangan</h2>
            <p>Desain yang kuat bergantung pada keseimbangan antara ruang kosong, kontras, dan arah pandangan mata penonton. Latih mata visualmu untuk merasakan keseimbangan yang alami.</p>
        </div>
        <img src="../image/art2.avif" alt="Komposisi">
    </div>

    <div class="section">
        <div class="text">
            <h2>🌈 Warna & Emosi</h2>
            <p>Warna mampu menyampaikan suasana dan pesan. Eksperimenlah dengan kombinasi hangat dan dingin untuk menciptakan nuansa yang berbeda, dari tenang hingga dramatis.</p>
        </div>
        <img src="../image/art4.avif" alt="Warna dan Emosi">
    </div>

    <div class="section">
        <div class="text">
            <h2>🖌️ Tipografi & Gaya</h2>
            <p>Pemilihan font dan gaya huruf adalah bagian penting dari komunikasi visual. Huruf bisa menjadi karya seni tersendiri bila dipadukan dengan proporsi dan kontras yang tepat.</p>
        </div>
        <img src="../image/art5.avif" alt="Tipografi">
    </div>
</section>

<footer>© 2025 EduArt | Made by Nurrahma 🎨</footer>

<script>
// Animasi muncul saat scroll
const sections = document.querySelectorAll('.section');
window.addEventListener('scroll', () => {
    sections.forEach(sec => {
        const top = sec.getBoundingClientRect().top;
        const trigger = window.innerHeight * 0.85;
        if (top < trigger) sec.classList.add('show');
    });
});
</script>
</body>
</html>

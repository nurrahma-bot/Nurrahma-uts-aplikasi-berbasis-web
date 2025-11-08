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
<title>Dashboard | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background-color: #0b0b0b;
    color: #fff;
    overflow-x: hidden;
    position: relative;
}

/* ================= HEADER ================= */
header {
    background: rgba(20, 20, 20, 0.95);
    position: fixed;
    top: 0; left: 0; right: 0;
    padding: 15px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    backdrop-filter: blur(8px);
    border-bottom: 1px solid #222;
    z-index: 1000;
}
header .logo {
    font-size: 24px;
    font-weight: 700;
    color: #ffce46;
    letter-spacing: 1px;
    text-shadow: 0 0 8px rgba(255, 206, 70, 0.4);
}
header nav a {
    margin: 0 15px;
    text-decoration: none;
    color: #ccc;
    font-weight: 500;
    transition: 0.3s;
}
header nav a:hover, header nav a.active {
    color: #ffce46;
}
header .user {
    display: flex;
    align-items: center;
    gap: 10px;
}
header .user img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: 2px solid #ffce46;
}

/* ================= HERO ================= */
.hero {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 120px 80px;
    background: radial-gradient(circle at top right, #1a1a1a, #0d0d0d);
    overflow: hidden;
    position: relative;
}
.hero::before {
    content: "";
    position: absolute;
    top: -150px; left: -100px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(255,206,70,0.25), transparent 60%);
    filter: blur(80px);
    z-index: 0;
}
.hero::after {
    content: "";
    position: absolute;
    bottom: -100px; right: -150px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(144,70,255,0.25), transparent 70%);
    filter: blur(100px);
    z-index: 0;
}
.hero-text {
    max-width: 550px;
    position: relative;
    z-index: 2;
    animation: fadeIn 1.5s ease;
}
.hero-text h1 {
    font-size: 48px;
    color: #ffce46;
    margin-bottom: 15px;
    text-shadow: 0 0 10px rgba(255, 206, 70, 0.5);
}
.hero-text p {
    color: #bbb;
    font-size: 17px;
    margin-bottom: 30px;
    line-height: 1.6;
}
.hero-text a {
    background: linear-gradient(90deg, #ffce46, #ffd86a);
    color: #111;
    padding: 12px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(255, 206, 70, 0.3);
}
.hero-text a:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255, 206, 70, 0.5);
}

/* ========== HERO IMAGE ========== */
.hero-image {
    position: relative;
    z-index: 2;
    animation: slideIn 1.5s ease;
}
.hero-image img {
    width: 500px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(255, 206, 70, 0.15);
    transform: rotate(2deg);
    transition: transform 0.4s ease;
}
.hero-image img:hover {
    transform: rotate(0deg) scale(1.02);
}

/* ========== BACKGROUND ELEMENTS ========== */
.shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    opacity: 0.25;
    z-index: 1;
}
.shape1 {
    top: 20%;
    left: 10%;
    width: 200px; height: 200px;
    background: #ffce46;
    animation: float 6s ease-in-out infinite;
}
.shape2 {
    bottom: 10%;
    right: 15%;
    width: 250px; height: 250px;
    background: #8e44ad;
    animation: float 7s ease-in-out infinite alternate;
}

/* ========== FOOTER ========== */
footer {
    background: #111;
    text-align: center;
    padding: 25px;
    color: #888;
    margin-top: 60px;
    font-size: 14px;
}

/* ========== ANIMATIONS ========== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(80px); }
    to { opacity: 1; transform: translateX(0); }
}
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}
</style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="logo">🎨 EduArt</div>
    <nav>
        <a href="dashboard.php" class="active">Home</a>
        <a href="art_design.php">Art & Design 101</a>
        <a href="gallery.php">Virtual Gallery</a>
        <a href="media_learning.php">Media Learning</a>
        <a href="play_create.php">Play & Create</a>
        <a href="artists.php">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="user">
        <img src="../image/user_png.jpg" alt="User">
        <span><?= htmlspecialchars($_SESSION['user_name']); ?></span>
        <a href="../auth/logout.php" style="color:#f55; margin-left:15px; text-decoration:none;">Logout</a>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="hero-text">
        <h1>Selamat Datang di EduArt 🎨</h1>
        <p>Temukan dunia seni digital yang penuh warna. Pelajari teknik desain, eksplorasi kreativitas, dan pamerkan karya terbaikmu di Virtual Gallery kami!</p>
        <a href="art_design.php">Mulai Eksplorasi</a>
    </div>
    <div class="hero-image">
        <img src="../image/dashboard_hero1.jpeg" alt="Digital Art Showcase">
    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>© 2025 EduArt. Dibuat oleh Nurrahma | Semua Hak Cipta Dilindungi.</p>
</footer>

</body>
</html>

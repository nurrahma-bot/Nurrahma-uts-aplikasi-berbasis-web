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
<title>Artists & Inspiration | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#0d0d0d;color:#fff;font-family:'Poppins',sans-serif;}
header{background:rgba(20,20,20,0.9);padding:15px 60px;display:flex;justify-content:space-between;align-items:center;position:fixed;top:0;left:0;right:0;z-index:100;}
header .logo{color:#ffce46;font-weight:700;}
header nav a{margin:0 15px;color:#ccc;text-decoration:none;}
header nav a:hover,header nav a.active{color:#ffce46;}
section{padding:120px 80px;}
.artist-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;}
.artist-card{background:#1a1a1a;padding:20px;border-radius:12px;text-align:center;transition:0.3s;}
.artist-card:hover{transform:translateY(-6px);}
.artist-card img{width:120px;height:120px;border-radius:50%;border:3px solid #ffce46;}
.artist-card h3{margin-top:10px;color:#ffce46;}
.artist-card p{color:#bbb;font-size:14px;}
.quote{font-style:italic;color:#999;margin-top:10px;}
footer{background:#111;text-align:center;padding:20px;color:#888;}
</style>
</head>
<body>
<!-- HEADER -->
<header>
    <div class="logo">🎨 EduArt</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="art_design.php">Art & Design 101</a>
        <a href="gallery.php">Virtual Gallery</a>
        <a href="media_learning.php">Media Learning</a>
        <a href="play_create.php">Play & Create</a>
        <a href="artists.php"  class="active">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section>
    <h2 style="color:#ffce46;margin-bottom:30px;">👩‍🎨 Artists & Inspiration</h2>
    <div class="artist-grid">
        <div class="artist-card">
            <img src="../image/art5.avif" alt="Leonardo da Vinci">
            <h3>Leonardo da Vinci</h3>
            <p>Seniman & penemu dengan karya fenomenal seperti Mona Lisa dan The Last Supper.</p>
            <div class="quote">“Seni tidak akan pernah selesai, hanya ditinggalkan.”</div>
        </div>
        <div class="artist-card">
            <img src="../image/art6.avif" alt="Frida Kahlo">
            <h3>Frida Kahlo</h3>
            <p>Pelukis Meksiko yang mengekspresikan identitas dan penderitaan lewat seni surealis.</p>
            <div class="quote">“Saya melukis diri saya karena saya yang paling saya kenal.”</div>
        </div>
        <div class="artist-card">
            <img src="../image/art7.avif" alt="Salvador Dalí">
            <h3>Salvador Dalí</h3>
            <p>Ikon surealisme yang menggabungkan mimpi dan realitas dalam visual eksentrik.</p>
            <div class="quote">“Perbedaan antara aku dan orang gila adalah aku tidak gila.”</div>
        </div>
    </div>
</section>

<footer>© 2025 EduArt | Artists & Inspiration</footer>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>About EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#0d0d0d;color:#fff;font-family:'Poppins',sans-serif;}
header{background:rgba(20,20,20,0.9);padding:15px 60px;display:flex;justify-content:space-between;align-items:center;position:fixed;top:0;left:0;right:0;}
header .logo{color:#ffce46;font-weight:700;}
header nav a{margin:0 15px;color:#ccc;text-decoration:none;}
header nav a:hover,header nav a.active{color:#ffce46;}
section{padding:120px 80px;text-align:center;}
section h2{color:#ffce46;margin-bottom:20px;}
section p{max-width:700px;margin:auto;color:#ccc;line-height:1.8;}
footer{background:#111;text-align:center;padding:20px;color:#888;margin-top:50px;}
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
        <a href="artists.php">Artists</a>
        <a href="about.php"  class="active">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section>
    <h2>✨ Tentang EduArt</h2>
    <p><strong>EduArt</strong> adalah platform edukasi seni dan multimedia interaktif yang dirancang untuk mempopulerkan pembelajaran seni visual secara digital. Kami percaya bahwa seni adalah bahasa universal yang dapat menyatukan kreativitas, teknologi, dan emosi manusia.</p>
    <p>Visi kami adalah menciptakan ruang pembelajaran yang inspiratif, interaktif, dan inklusif bagi pelajar, seniman, dan siapa pun yang ingin mengekspresikan diri melalui seni.</p>
</section>

<footer>© 2025 EduArt | Made by Nurrahma</footer>
</body>
</html>

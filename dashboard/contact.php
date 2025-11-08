<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Contact | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#0d0d0d;color:#fff;font-family:'Poppins',sans-serif;}
header{background:rgba(20,20,20,0.9);padding:15px 60px;display:flex;justify-content:space-between;align-items:center;position:fixed;top:0;left:0;right:0;}
header .logo{color:#ffce46;font-weight:700;}
header nav a{margin:0 15px;color:#ccc;text-decoration:none;}
header nav a:hover,header nav a.active{color:#ffce46;}
section{padding:120px 80px;text-align:center;}
form{max-width:500px;margin:auto;text-align:left;background:#1a1a1a;padding:30px;border-radius:12px;}
form label{display:block;margin-top:15px;color:#ffce46;}
form input,form textarea{width:100%;padding:10px;border:none;border-radius:8px;margin-top:5px;background:#2c2c2c;color:#fff;}
form button{margin-top:20px;padding:10px 20px;background:#ffce46;border:none;border-radius:8px;font-weight:bold;cursor:pointer;}
.socials a{margin:0 10px;color:#ffce46;text-decoration:none;}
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
        <a href="about.php">About</a>
        <a href="contact.php"  class="active">Contact</a>
    </nav>
</header>

<section>
    <h2 style="color:#ffce46;">📞 Hubungi Kami</h2>
    <form>
        <label>Nama Lengkap</label>
        <input type="text" required>
        <label>Email</label>
        <input type="email" required>
        <label>Pesan</label>
        <textarea rows="5" required></textarea>
        <button type="submit">Kirim Pesan</button>
    </form>

    <div class="socials" style="margin-top:30px;">
        <a href="#">Instagram</a> | 
        <a href="#">YouTube</a> | 
        <a href="#">Facebook</a>
    </div>
</section>

<footer>© 2025 EduArt | Contact & Join Us</footer>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Play & Create | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {background:#0d0d0d; color:#fff; font-family:'Poppins',sans-serif; margin:0;}
header {background:rgba(20,20,20,0.9); padding:15px 60px; position:fixed; top:0; left:0; right:0; display:flex; justify-content:space-between; align-items:center;}
header .logo{color:#ffce46; font-weight:700;}
header nav a{margin:0 15px; color:#ccc; text-decoration:none;}
header nav a:hover, header nav a.active{color:#ffce46;}
section {padding:120px 80px; text-align:center;}
.color-box {width:200px; height:200px; margin:20px auto; border-radius:10px; border:2px solid #ffce46;}
input[type="color"] {margin:10px; width:60px; height:40px; border:none; cursor:pointer;}
footer{background:#111; text-align:center; padding:20px; color:#888;}
</style>
<script>
function mixColors(){
    let c1=document.getElementById('color1').value;
    let c2=document.getElementById('color2').value;
    document.getElementById('result').style.background=`linear-gradient(135deg, ${c1}, ${c2})`;
}
</script>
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
        <a href="play_create.php"  class="active">Play & Create</a>
        <a href="artists.php">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>
<section>
    <h2>🎨 Color Mixer</h2>
    <p>Pilih dua warna dan lihat hasil campurannya!</p>
    <div>
        <input type="color" id="color1" value="#ff0000" onchange="mixColors()">
        <input type="color" id="color2" value="#0000ff" onchange="mixColors()">
    </div>
    <div class="color-box" id="result"></div>
</section>

<footer>© 2025 EduArt | Play & Create Interactive</footer>
</body>
</html>

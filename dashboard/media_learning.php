<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Media Learning | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#0d0d0d;color:#fff;font-family:'Poppins',sans-serif;}
header{background:rgba(20,20,20,0.9);padding:15px 60px;display:flex;justify-content:space-between;align-items:center;position:fixed;top:0;left:0;right:0;z-index:100;}
header .logo{color:#ffce46;font-weight:700;}
header nav a{margin:0 15px;color:#ccc;text-decoration:none;}
header nav a:hover,header nav a.active{color:#ffce46;}
section{padding:120px 60px;}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:25px;}
.video-card{background:#1a1a1a;border-radius:12px;overflow:hidden;box-shadow:0 10px 20px rgba(255,206,70,0.1);}
.video-card iframe{width:100%;height:200px;border:none;}
.video-card h4{color:#ffce46;padding:10px;}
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
        <a href="media_learning.php"  class="active">Media Learning</a>
        <a href="play_create.php">Play & Create</a>
        <a href="artists.php">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section>
    <h2 style="color:#ffce46;margin-bottom:30px;">📺 Media Learning</h2>
    <div class="grid">
        <div class="video-card">
            <iframe src="https://www.youtube.com/embed/Z1Yd7upQsXY"></iframe>
            <h4>Pengantar Desain Grafis Digital</h4>
        </div>
        <div class="video-card">
            <iframe src="https://www.youtube.com/embed/Vl0H-qTclOg"></iframe>
            <h4>Dasar Komposisi Seni Visual</h4>
        </div>
        <div class="video-card">
            <iframe src="https://www.youtube.com/embed/NcGdL5Z-bZg"></iframe>

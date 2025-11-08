<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
include("../include/db.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Virtual Gallery | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    background: #0d0d0d;
    color: #fff;
    font-family: 'Poppins', sans-serif;
}
header {
    background: rgba(20,20,20,0.9);
    padding: 15px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    backdrop-filter: blur(6px);
}
header .logo {
    color: #ffce46;
    font-weight: 700;
    font-size: 22px;
}
header nav a {
    margin: 0 15px;
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
}
header nav a:hover, header nav a.active {
    color: #ffce46;
}
.gallery-section {
    padding: 120px 60px;
}
.gallery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}
.upload-btn {
    background: #ffce46;
    color: #000;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    transition: background 0.3s;
    text-decoration: none;
}
.upload-btn:hover {
    background: #e6b93f;
}
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}
.card {
    background: #1a1a1a;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(255,206,70,0.1);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: translateY(-8px);
}
.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.card-content {
    padding: 20px;
}
.card-content h3 {
    color: #ffce46;
    margin-bottom: 8px;
}
.card-content p {
    color: #ccc;
    font-size: 14px;
}
.artist {
    margin-top: 10px;
    font-style: italic;
    color: #999;
    font-size: 13px;
}
footer {
    background: #111;
    text-align: center;
    padding: 20px;
    color: #888;
}
</style>
</head>
<body>
<header>
    <div class="logo">🎨 EduArt</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="art_design.php">Art & Design 101</a>
        <a href="gallery.php" class="active">Virtual Gallery</a>
        <a href="media_learning.php">Media Learning</a>
        <a href="play_create.php">Play & Create</a>
        <a href="artists.php">Artists</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="gallery-section">
    <div class="gallery-header">
        <h2 style="color:#ffce46;">🖼️ Virtual Gallery</h2>
        <a href="upload_gallery.php" class="upload-btn">+ Upload Gambar</a>
    </div>

    <div class="gallery-grid">
        <?php
        $query = "SELECT * FROM gallery 
                  WHERE image_path IS NOT NULL AND image_path != '' 
                  ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='card'>
                    <img src='../assets/{$row['image_path']}' alt='{$row['title']}'>
                    <div class='card-content'>
                        <h3>{$row['title']}</h3>
                        <p>{$row['description']}</p>
                        <div class='artist'>👩‍🎨 {$row['artist_name']}</div>
                    </div>
                </div>";
            }
        } else {
            echo "<p>Tidak ada karya yang ditampilkan saat ini.</p>";
        }
        ?>
    </div>
</section>

<footer>© 2025 EduArt | Virtual Gallery</footer>
</body>
</html>

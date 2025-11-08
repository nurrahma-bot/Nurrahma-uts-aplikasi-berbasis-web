<?php
session_start();
include '../include/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($name && $email && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $message = "⚠️ Password tidak cocok!";
        } else {
            // Cek apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $message = "⚠️ Email sudah terdaftar!";
            } else {
                // Simpan akun baru
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $default_pic = "default.png";

                $insert = $conn->prepare("INSERT INTO users (name, email, password, profile_pic) VALUES (?, ?, ?, ?)");
                $insert->bind_param("ssss", $name, $email, $hash, $default_pic);

                if ($insert->execute()) {
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['user_name'] = $name;
                    header("Location: ../dashboard/dashboard.php");
                    exit();
                } else {
                    $message = "❌ Terjadi kesalahan saat membuat akun.";
                }
            }
        }
    } else {
        $message = "⚠️ Semua kolom wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun | EduArt</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top right, #1a1a1a, #0d0d0d);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #fff;
}

/* Glow background */
body::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    top: -100px;
    right: -150px;
    background: radial-gradient(circle, rgba(255,206,70,0.15), transparent 70%);
    filter: blur(80px);
}
body::after {
    content: "";
    position: absolute;
    width: 400px;
    height: 400px;
    bottom: -80px;
    left: -120px;
    background: radial-gradient(circle, rgba(255,206,70,0.1), transparent 70%);
    filter: blur(60px);
}

/* Container */
.register-box {
    position: relative;
    background: rgba(20,20,20,0.95);
    border: 1px solid rgba(255,206,70,0.2);
    border-radius: 20px;
    padding: 40px;
    width: 380px;
    text-align: center;
    box-shadow: 0 0 25px rgba(255,206,70,0.08);
    backdrop-filter: blur(8px);
    animation: fadeIn 1.2s ease;
}
.register-box h2 {
    color: #ffce46;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 0 0 8px rgba(255,206,70,0.3);
}
.message {
    color: #ff7575;
    margin-bottom: 12px;
    font-size: 14px;
}

/* Input Fields */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    background: #1a1a1a;
    color: #fff;
    outline: none;
    font-size: 15px;
    transition: 0.3s;
    border: 1px solid transparent;
}
input:focus {
    border-color: #ffce46;
    box-shadow: 0 0 10px rgba(255,206,70,0.3);
}

/* Button */
button {
    margin-top: 10px;
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #ffce46, #ffd86a);
    border: none;
    border-radius: 10px;
    color: #111;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(255,206,70,0.25);
}
button:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(255,206,70,0.35);
}

/* Link */
p {
    margin-top: 15px;
    font-size: 14px;
    color: #bbb;
}
a {
    color: #ffce46;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}
a:hover {
    color: #fff;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
    <div class="register-box">
        <h2>Daftar Akun EduArt</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>

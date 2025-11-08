<?php
session_start();
include('../include/db.php');

$error = "";

// Jika form disubmit
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: ../dashboard/dashboard.php");
            exit();
        } else {
            $error = "⚠️ Password salah!";
        }
    } else {
        $error = "⚠️ Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | EduArt</title>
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
.login-container {
    position: relative;
    background: rgba(20,20,20,0.95);
    border: 1px solid rgba(255,206,70,0.2);
    border-radius: 20px;
    padding: 40px;
    width: 370px;
    text-align: center;
    box-shadow: 0 0 25px rgba(255,206,70,0.08);
    backdrop-filter: blur(8px);
    animation: fadeIn 1.2s ease;
}
.login-container h2 {
    color: #ffce46;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 0 0 8px rgba(255,206,70,0.3);
}
.error {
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
    <div class="login-container">
        <h2>Login ke EduArt</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>

        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
</body>
</html>

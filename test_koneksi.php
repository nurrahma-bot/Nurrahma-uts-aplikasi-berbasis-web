<?php
include __DIR__ . '/include/db.php'; // gunakan path absolut agar lebih aman

if ($conn) {
    echo "<h2 style='color:green;'>✅ Koneksi ke database berhasil!</h2>";
} else {
    echo "<h2 style='color:red;'>❌ Koneksi gagal.</h2>";
}
?>

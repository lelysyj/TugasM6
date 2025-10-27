<?php
// Tentukan username dan password yang benar
$valid_username = "admin";
$valid_password = "12345";

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Validasi input
    if ($username === $valid_username && $password === $valid_password) {
        echo "<h3>Login berhasil!</h3>";
        echo "<p>Selamat datang, <b>$username</b>.</p>";
    } else {
        echo "<h3>Login gagal!</h3>";
        echo "<p>Username atau password salah.</p>";
        echo '<a href="login.html">Coba lagi</a>';
    }
} else {
    echo "Silakan akses melalui form login.";
}
?>
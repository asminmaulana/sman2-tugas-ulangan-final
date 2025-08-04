<?php
session_start();
include "koneksi.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "123") {
        $_SESSION['login'] = "admin";
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nama='$username' AND password='$password'");
        if (mysqli_num_rows($query) == 1) {
            $_SESSION['login'] = "siswa";
            $_SESSION['nama'] = $username;
            header("Location: siswa/dashboard.php");
            exit;
        } else {
            $error = "Login gagal! Username atau Password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SMAN 2 CIKARANG SELATAN</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-box">
        <h2>SMAN 2 CIKARANG SELATAN</h2>
        <p class="tagline">🌈 Aplikasi Penugasan & Ulangan Harian 🌈</p>
        <form method="post">
            <input type="text" name="username" placeholder="Nama / Admin" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Masuk</button>
            <p class="error"><?= $error ?></p>
        </form>
    </div>
</body>
</html>
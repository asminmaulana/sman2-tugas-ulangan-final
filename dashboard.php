<?php
session_start();
if ($_SESSION['login'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}
$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>👩‍🎓 Selamat Datang, <?= $nama ?>!</h2>
    <ul>
        <li><a href="hadir.php">✅ Daftar Hadir</a></li>
        <li><a href="tugas.php">📤 Upload Tugas</a></li>
        <li><a href="ulangan.php">🧠 Kerjakan Ulangan</a></li>
        <li><a href="logout.php">🚪 Keluar</a></li>
    </ul>
</body>
</html>

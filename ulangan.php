<?php
include "../koneksi.php";
session_start();
if ($_SESSION['login'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}
$nama = $_SESSION['nama'];

if (isset($_POST['submit'])) {
    foreach ($_POST['jawaban'] as $id => $jawab) {
        $soal = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ulangan WHERE id=$id"));
        $benar = ($jawab == $soal['jawaban']) ? 1 : 0;
        mysqli_query($koneksi, "INSERT INTO jawaban(nama_siswa, soal_id, jawaban, benar) VALUES('$nama', $id, '$jawab', $benar)");
    }
    echo "<script>alert('Ulangan selesai!');window.location='dashboard.php';</script>";
    exit;
}

$soal = mysqli_query($koneksi, "SELECT * FROM ulangan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ulangan Harian</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>🧠 Ulangan Harian</h2>
    <form method="post">
        <?php while ($s = mysqli_fetch_assoc($soal)): ?>
            <p><b><?= $s['soal'] ?></b></p>
            <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="A" required> A. <?= $s['a'] ?><br>
            <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="B"> B. <?= $s['b'] ?><br>
            <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="C"> C. <?= $s['c'] ?><br>
            <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="D"> D. <?= $s['d'] ?><br>
            <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="E"> E. <?= $s['e'] ?><br><br>
        <?php endwhile; ?>
        <button type="submit" name="submit">Kirim Jawaban</button>
    </form>
</body>
</html>

<?php
include "../koneksi.php";
session_start();
if ($_SESSION['login'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $password = $_POST['password'];
    mysqli_query($koneksi, "INSERT INTO siswa(nama, kelas, password) VALUES('$nama', '$kelas', '$password')");
}

$siswa = mysqli_query($koneksi, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Siswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>📋 Input Data Siswa</h2>
    <form method="post">
        Nama: <input type="text" name="nama" required><br>
        Kelas: <input type="text" name="kelas" required><br>
        Password: <input type="text" name="password" required><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <h3>Daftar Siswa</h3>
    <table border="1">
        <tr><th>Nama</th><th>Kelas</th><th>Password</th></tr>
        <?php while($row = mysqli_fetch_assoc($siswa)): ?>
        <tr>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kelas'] ?></td>
            <td><?= $row['password'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

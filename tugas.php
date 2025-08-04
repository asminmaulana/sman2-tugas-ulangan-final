<?php
include "../koneksi.php";
session_start();
if ($_SESSION['login'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}
$nama = $_SESSION['nama'];

if (isset($_POST['upload'])) {
    $file_name = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/" . $file_name);
    mysqli_query($koneksi, "INSERT INTO tugas(nama_siswa, file) VALUES('$nama', '$file_name')");
    echo "<script>alert('Tugas berhasil dikirim!');window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Tugas</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>📤 Upload Tugas (PDF, Word, MP4, Foto)</h2>
    <form method="post" enctype="multipart/form-data">
        Pilih File: <input type="file" name="file" required><br>
        <button type="submit" name="upload">Kirim</button>
    </form>
</body>
</html>

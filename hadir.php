<?php
include "../koneksi.php";
session_start();
if ($_SESSION['login'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}
$nama = $_SESSION['nama'];

mysqli_query($koneksi, "INSERT INTO presensi(nama_siswa) VALUES('$nama')");
echo "<script>alert('Presensi berhasil!');window.location='dashboard.php';</script>";
?>

<?php
include "../koneksi.php";
session_start();
if ($_SESSION['login'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT s.nama, 
    (SELECT AVG(nilai) FROM tugas t WHERE t.nama_siswa = s.nama) AS nilai_tugas,
    (SELECT COUNT(*) FROM jawaban j JOIN ulangan u ON j.soal_id = u.id WHERE j.nama_siswa = s.nama AND j.jawaban = u.jawaban) AS benar
FROM siswa s");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekap_nilai.xls");
?>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Nilai Tugas</th>
        <th>Skor Ulangan</th>
        <th>Total Rata-Rata</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($query)): 
        $nilai_tugas = (int)$row['nilai_tugas'];
        $ulangan = (int)$row['benar'] * 20; // contoh 5 soal × 20 = 100
        $rata = round(($nilai_tugas + $ulangan) / 2);
    ?>
    <tr>
        <td><?= $row['nama'] ?></td>
        <td><?= $nilai_tugas ?></td>
        <td><?= $ulangan ?></td>
        <td><?= $rata ?></td>
    </tr>
    <?php endwhile; ?>
</table>

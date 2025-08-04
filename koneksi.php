<?php
$koneksi = mysqli_connect("localhost", "root", "", "sman2");

if (mysqli_connect_errno()) {
    echo "Koneksi gagal: " . mysqli_connect_error();
}
?>
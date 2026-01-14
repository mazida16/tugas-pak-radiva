<?php
$koneksi = mysqli_connect("localhost", "root", "", "penjualan_mobil");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

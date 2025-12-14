<?php
$conn = mysqli_connect("localhost", "root", "", "toko_baju");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

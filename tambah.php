<?php
include "db.php";

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $ukuran = $_POST['ukuran'];
  $kategori = $_POST['kategori'];

  mysqli_query($conn,
    "INSERT INTO produk (nama, harga, ukuran, kategori)
     VALUES ('$nama', '$harga', '$ukuran', '$kategori')"
  );

  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Produk</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Tambah Produk Baju</h2>

  <a href="index.php">← Kembali</a>

  <form method="POST">
    <input type="text" name="nama" placeholder="Nama Pakaian" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="text" name="ukuran" placeholder="Ukuran (S/M/L/XL)" required>
    <input type="text" name="kategori" placeholder="Kategori (Kaos/Jaket/dll)" required>

    <br><br>

    <button type="submit" name="simpan">Simpan</button>
  </form>
</div>

</body>
</html>

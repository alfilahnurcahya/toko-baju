<?php
include "db.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$p = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $ukuran = $_POST['ukuran'];
  $kategori = $_POST['kategori'];

  mysqli_query($conn,
    "UPDATE produk SET
      nama='$nama',
      harga='$harga',
      ukuran='$ukuran',
      kategori='$kategori'
     WHERE id=$id"
  );

  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Produk</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Edit Produk Pakaian</h2>
  <a href="index.php">← Kembali</a>

  <form method="POST">
    <input type="text" name="nama" value="<?= $p['nama']; ?>" required>
    <input type="number" name="harga" value="<?= $p['harga']; ?>" required>
    <input type="text" name="ukuran" value="<?= $p['ukuran']; ?>" required>
    <input type="text" name="kategori" value="<?= $p['kategori']; ?>" required>

    <br><br>
    <button type="submit" name="update">Update</button>
  </form>
</div>

</body>
</html>

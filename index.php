<?php
include "db.php";

// ambil keyword search (jika ada)
$keyword = $_GET['keyword'] ?? '';

if ($keyword != '') {
  $query = mysqli_query(
    $conn,
    "SELECT * FROM produk
     WHERE nama LIKE '%$keyword%'
     OR kategori LIKE '%$keyword%'
     ORDER BY id DESC"
  );
} else {
  $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Toko</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

  <!-- HEADER -->
  <div class="shop-header">
  <div class="brand">
    <img src="assets/logo.png" alt="Logo Toko">
    <div>
      <h1>Althrift_Scnd Admin</h1>
      <p>Kelola produk toko online</p>
    </div>
  </div>
</div>


  <!-- SEARCH -->
  <div class="search-box">
    <form method="GET">
      <input
        type="text"
        name="keyword"
        placeholder="Cari nama atau kategori..."
        value="<?= htmlspecialchars($keyword) ?>"
      >
      <button type="submit" class="btn">Cari</button>
    </form>
  </div>

<!-- TITLE -->
<h2>Daftar Produk Baju</h2>

<!-- BUTTON TAMBAH -->
<a href="tambah.php" class="btn">+ Tambah Produk</a>
  <!-- TABLE -->
  <table>
    <tr>
      <th>Nama</th>
      <th>Harga</th>
      <th>Ukuran</th>
      <th>Kategori</th>
      <th>Aksi</th>
    </tr>

    <?php if (mysqli_num_rows($query) == 0): ?>
      <tr>
        <td colspan="5" style="text-align:center;">Belum Ada Produk</td>
      </tr>
    <?php endif; ?>

    <?php while ($p = mysqli_fetch_assoc($query)): ?>
      <tr>
        <td><?= htmlspecialchars($p['nama']); ?></td>
        <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
        <td>
          <span class="badge ukuran"><?= htmlspecialchars($p['ukuran']); ?></span>
        </td>
        <td>
          <span class="badge kategori"><?= htmlspecialchars($p['kategori']); ?></span>
        </td>
        <td class="aksi">
          <a class="btn-warning" href="edit.php?id=<?= $p['id']; ?>">Edit</a>
          <a class="btn-danger"
             href="hapus.php?id=<?= $p['id']; ?>"
             onclick="return confirm('Yakin hapus produk?')">
             Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>

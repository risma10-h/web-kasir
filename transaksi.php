<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// tambah transaksi
if (isset($_POST['beli'])) {
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    // ambil data produk
    $produk = $conn->query("SELECT * FROM produk WHERE id=$produk_id")->fetch_assoc();
    if (!$produk) {
        die("Produk tidak ditemukan.");
    }

    // hitung total
    $total = $produk['harga'] * $jumlah;

    // insert transaksi
    $conn->query("INSERT INTO transaksi (produk_id, jumlah, total, kasir_id) 
                  VALUES ($produk_id, $jumlah, $total, {$user['id']})");

    // kurangi stok
    $conn->query("UPDATE produk SET stok = stok - $jumlah WHERE id=$produk_id");

    // redirect ke dashboard
    header("Location: dashboard.php");
    exit;
}

// ambil semua produk yang stoknya masih ada
$produk = $conn->query("SELECT * FROM produk WHERE stok > 0");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Transaksi - Kasir TokoApp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3 shadow">
  <a href="dashboard.php" class="navbar-brand">Kasir TokoApp</a>
  <div>
    <span class="text-white me-3"><?= $user['username'] ?> (<?= $user['role'] ?>)</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <h2>Transaksi Penjualan</h2>
  <form method="post" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Produk</label>
      <select name="produk_id" class="form-select" required>
        <option value="">-- Pilih Produk --</option>
        <?php while ($row = $produk->fetch_assoc()): ?>
          <option value="<?= $row['id'] ?>">
            <?= $row['nama'] ?> - Rp<?= number_format($row['harga'],0,',','.') ?> (Stok: <?= $row['stok'] ?>)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Jumlah</label>
      <input type="number" name="jumlah" class="form-control" min="1" required>
    </div>
    <div class="col-md-3 align-self-end">
      <button type="submit" name="beli" class="btn btn-success w-100">Beli</button>
    </div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
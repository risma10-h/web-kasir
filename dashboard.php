<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kasir TokoApp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3 shadow">
  <span class="navbar-brand">Kasir TokoApp</span>
  <div>
    <span class="text-white me-3"><?= $user['username'] ?> (<?= $user['role'] ?>)</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container py-5">
  <h2 class="mb-4">Menu Utama</h2>
  <div class="row g-4">
    <?php if ($user['role'] == 'admin'): ?>
    <div class="col-md-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-box-seam display-4 text-primary"></i>
          <h5 class="card-title mt-3">Kelola Produk</h5>
          <p class="card-text">Tambah, ubah, atau hapus produk.</p>
          <a href="produk.php" class="btn btn-primary">Buka</a>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="col-md-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-cash-coin display-4 text-success"></i>
          <h5 class="card-title mt-3">Transaksi</h5>
          <p class="card-text">Lakukan penjualan produk.</p>
          <a href="transaksi.php" class="btn btn-success">Buka</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-journal-text display-4 text-warning"></i>
          <h5 class="card-title mt-3">Riwayat Transaksi</h5>
          <p class="card-text">Lihat catatan transaksi.</p>
          <a href="riwayat.php" class="btn btn-warning">Buka</a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Query berdasarkan role
if ($user['role'] == 'kasir') {
    $sql = "SELECT t.id, p.nama AS produk, t.jumlah, t.total, u.username AS kasir, t.created_at
            FROM transaksi t
            JOIN produk p ON t.produk_id = p.id
            JOIN users u ON t.kasir_id = u.id
            WHERE t.kasir_id = {$user['id']}
            ORDER BY t.created_at DESC";
} else {
    $sql = "SELECT t.id, p.nama AS produk, t.jumlah, t.total, u.username AS kasir, t.created_at
            FROM transaksi t
            JOIN produk p ON t.produk_id = p.id
            JOIN users u ON t.kasir_id = u.id
            ORDER BY t.created_at DESC";
}

$result = $conn->query($sql);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Riwayat Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; }
    .table { border-radius: 12px; overflow: hidden; }
    .table thead { background: #212529; color: #fff; }
    .table-hover tbody tr:hover { background-color: #f1f1f1; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Kasir TokoApp</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        <?= htmlspecialchars($user['username']) ?> (<?= $user['role'] ?>)
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="card shadow p-4">
    <h3 class="mb-4">📜 Riwayat Transaksi</h3>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Kasir</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['produk'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><span class="badge bg-success">Rp<?= number_format($row['total'], 0, ',', '.') ?></span></td>
                <td><?= $row['kasir'] ?></td>
                <td><?= $row['created_at'] ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">Belum ada transaksi</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali</a>
  </div>
</div>

</body>
</html>
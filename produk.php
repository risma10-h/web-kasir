<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
if ($user['role'] != 'admin') {
    echo "<div class='alert alert-danger'>Akses ditolak! Hanya admin yang bisa mengelola produk.</div>";
    exit;
}

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $conn->query("INSERT INTO produk (nama,harga,stok) VALUES ('$nama','$harga','$stok')");
    header("Location: produk.php");
    exit;
}

// Update produk
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $conn->query("UPDATE produk SET nama='$nama', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: produk.php");
    exit;
}

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM produk WHERE id=$id");
    header("Location: produk.php");
    exit;
}

// Ambil data produk
$produk = $conn->query("SELECT * FROM produk");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
  <a href="dashboard.php" class="navbar-brand">Aplikasi Kasir</a>
  <div>
    <span class="text-white me-3"><?= $user['username'] ?> (<?= $user['role'] ?>)</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <h2>Kelola Produk</h2>
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Produk</button>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $produk->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= number_format($row['harga'],0,',','.') ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
          <button class="btn btn-warning btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
          <a href="produk.php?hapus=<?= $row['id'] ?>" 
             class="btn btn-danger btn-sm" 
             onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
        </td>
      </tr>

      <!-- Modal Edit -->
      <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <div class="mb-3">
                  <label>Nama</label>
                  <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                </div>
                <div class="mb-3">
                  <label>Harga</label>
                  <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                </div>
                <div class="mb-3">
                  <label>Stok</label>
                  <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" name="edit" class="btn btn-success">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
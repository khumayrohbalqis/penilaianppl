<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit();
}
include __DIR__ . "/../koneksi.php";
include "navbar_owner.php";

// ambil ringkasan data
$jml_pembeli   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pembeli"))['total'];
$jml_barang    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang"))['total'];
$jml_penjualan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penjualan"))['total'];
$total_uang    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM penjualan"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Owner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">👑 Selamat Datang, Owner</h2>
  <p class="lead">Anda memiliki akses penuh ke semua menu: <b>Pembeli</b>, <b>Barang</b>, <b>Penjualan</b>, dan <b>Laporan</b>.</p>

  <div class="row mt-4">
    <div class="col-md-3">
      <div class="card text-bg-primary shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title">Pembeli</h5>
          <p class="display-6 fw-bold"><?= $jml_pembeli; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-success shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title">Barang</h5>
          <p class="display-6 fw-bold"><?= $jml_barang; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-warning shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title">Penjualan</h5>
          <p class="display-6 fw-bold"><?= $jml_penjualan; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-danger shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title">Total Pendapatan</h5>
          <p class="fw-bold">Rp <?= number_format($total_uang, 0, ',', '.'); ?></p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

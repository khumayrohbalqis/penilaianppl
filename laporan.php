<?php
include "../koneksi.php";   // path diperbaiki
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan (Owner)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2 class="mb-3">📊 Laporan Penjualan</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Pembeli</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $res = mysqli_query($koneksi, "
          SELECT p.id_penjualan,
                 pembeli.nama_pembeli,
                 barang.nama_barang,
                 p.jumlah,
                 p.total_harga,
                 p.tanggal
          FROM penjualan p
          LEFT JOIN pembeli ON p.id_pembeli = pembeli.id_pembeli
          LEFT JOIN barang ON p.id_barang = barang.id_barang
          ORDER BY p.tanggal DESC
      ");
      while ($row = mysqli_fetch_assoc($res)) {
          echo "<tr>
                  <td>{$no}</td>
                  <td>{$row['nama_pembeli']}</td>
                  <td>{$row['nama_barang']}</td>
                  <td>{$row['jumlah']}</td>
                  <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
                  <td>" . date('d-m-Y H:i:s', strtotime($row['tanggal'])) . "</td>
                </tr>";
          $no++;
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>

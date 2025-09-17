<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Penjualan (Owner)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Data Penjualan</h2>
  <a href="penjualan_tambah_owner.php" class="btn btn-primary mb-3">+ Tambah Penjualan</a>

  <table class="table table-bordered">
    <tr>
      <th>No</th>
      <th>Nama Pembeli</th>
      <th>Nama Barang</th>
      <th>Jumlah</th>
      <th>Total Harga</th>
      <th>Tanggal</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no=1;
    $sql = mysqli_query($koneksi, "
      SELECT p.*, b.nama_barang, pb.nama_pembeli 
      FROM penjualan p
      LEFT JOIN barang b ON p.id_barang=b.id_barang
      LEFT JOIN pembeli pb ON p.id_pembeli=pb.id_pembeli
      ORDER BY p.id_penjualan DESC
    ");
    while($d=mysqli_fetch_assoc($sql)){
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $d['nama_pembeli']; ?></td>
      <td><?= $d['nama_barang']; ?></td>
      <td><?= $d['jumlah']; ?></td>
      <td>Rp <?= number_format($d['total_harga'],0,',','.'); ?></td>
      <td><?= $d['tanggal']; ?></td>
      <td>
        <a href="penjualan_edit_owner.php?id=<?= $d['id_penjualan']; ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="penjualan_hapus_owner.php?id=<?= $d['id_penjualan']; ?>" 
           class="btn btn-sm btn-danger"
           onclick="return confirm('Yakin hapus data?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>

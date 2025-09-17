<?php
include "../koneksi.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan='$id'");
$data = mysqli_fetch_assoc($q);

if(isset($_POST['update'])){
    $jumlah = $_POST['jumlah'];

    $qbarang = mysqli_query($koneksi, "SELECT harga FROM barang WHERE id_barang='{$data['id_barang']}'");
    $barang = mysqli_fetch_assoc($qbarang);

    $total = $jumlah * $barang['harga'];

    mysqli_query($koneksi, "UPDATE penjualan SET jumlah='$jumlah', total_harga='$total' WHERE id_penjualan='$id'");

    header("Location: penjualan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Penjualan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Edit Penjualan</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="penjualan.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>

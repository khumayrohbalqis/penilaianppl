<?php
include "../koneksi.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($q);

if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE barang 
                            SET nama_barang='$nama', harga='$harga', stok='$stok' 
                            WHERE id_barang='$id'");

    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Edit Barang</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="barang.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>

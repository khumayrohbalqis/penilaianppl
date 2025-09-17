<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    $qbarang = mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE id_barang='$id_barang'");
    $barang = mysqli_fetch_assoc($qbarang);

    if($jumlah > $barang['stok']){
        echo "<script>alert('Stok tidak mencukupi!'); window.location='penjualan_tambah_owner.php';</script>";
        exit();
    }

    $total = $jumlah * $barang['harga'];

    mysqli_query($koneksi, "INSERT INTO penjualan (id_pembeli,id_barang,jumlah,total_harga,tanggal) 
                            VALUES('$id_pembeli','$id_barang','$jumlah','$total',NOW())");

    mysqli_query($koneksi, "UPDATE barang SET stok=stok-$jumlah WHERE id_barang='$id_barang'");

    header("Location: penjualan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Penjualan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Tambah Penjualan</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Pembeli</label>
      <select name="id_pembeli" class="form-control" required>
        <option value="">-- Pilih Pembeli --</option>
        <?php
        $pb = mysqli_query($koneksi,"SELECT * FROM pembeli");
        while($row=mysqli_fetch_assoc($pb)){
            echo "<option value='{$row['id_pembeli']}'>{$row['nama_pembeli']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Barang</label>
      <select name="id_barang" class="form-control" required>
        <option value="">-- Pilih Barang --</option>
        <?php
        $br = mysqli_query($koneksi,"SELECT * FROM barang");
        while($row=mysqli_fetch_assoc($br)){
            echo "<option value='{$row['id_barang']}'>{$row['nama_barang']} (stok: {$row['stok']})</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="penjualan.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>

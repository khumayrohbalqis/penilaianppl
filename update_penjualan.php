<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM penjualan WHERE id_penjualan=$id"));

if(isset($_POST['update'])){
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang  = $_POST['id_barang'];
    $jumlah     = $_POST['jumlah'];

    $qBarang = mysqli_query($koneksi, "SELECT harga FROM barang WHERE id_barang=$id_barang");
    $barang  = mysqli_fetch_assoc($qBarang);
    $total   = $barang['harga'] * $jumlah;

    mysqli_query($koneksi,"UPDATE penjualan SET id_pembeli=$id_pembeli,id_barang=$id_barang,jumlah=$jumlah,total_harga=$total WHERE id_penjualan=$id");
    header("Location: penjualan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-5">
<h2>Update Penjualan</h2>
<form method="POST">
<div class="mb-3">
<label>Pembeli</label>
<select name="id_pembeli" class="form-control" required>
<?php
$q = mysqli_query($koneksi,"SELECT * FROM pembeli");
while($row=mysqli_fetch_assoc($q)){
    $sel = ($row['id_pembeli']==$data['id_pembeli'])?"selected":"";
    echo "<option value='".$row['id_pembeli']."' $sel>".$row['nama_pembeli']."</option>";
}
?>
</select>
</div>
<div class="mb-3">
<label>Barang</label>
<select name="id_barang" class="form-control" required>
<?php
$q = mysqli_query($koneksi,"SELECT * FROM barang");
while($row=mysqli_fetch_assoc($q)){
    $sel = ($row['id_barang']==$data['id_barang'])?"selected":"";
    echo "<option value='".$row['id_barang']."' $sel>".$row['nama_barang']."</option>";
}
?>
</select>
</div>
<div class="mb-3">
<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control" min="1" value="<?= $data['jumlah'] ?>" required>
</div>
<button type="submit" name="update" class="btn btn-primary">Update</button>
<a href="penjualan.php" class="btn btn-secondary">Batal</a>
</form>
</div>
</body>
</html>

<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'owner'){
    header("Location: ../login.php");
    exit();
}
include "../includes/koneksi.php";
include "../includes/navbar.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', $harga, $stok)");
    header("Location: barang.php");
}
?>

<div class="container mt-4">
<h2>Tambah Barang</h2>
<form method="POST">
<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control" required>
</div>
<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>
<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>
<button type="submit" name="simpan" class="btn btn-success">Simpan</button>
<a href="barang.php" class="btn btn-secondary">Batal</a>
</form>
</div>

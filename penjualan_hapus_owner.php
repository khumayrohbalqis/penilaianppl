<?php
include "../koneksi.php";
$id = $_GET['id'];

// kembalikan stok sebelum hapus
$q = mysqli_query($koneksi,"SELECT * FROM penjualan WHERE id_penjualan='$id'");
$data = mysqli_fetch_assoc($q);

mysqli_query($koneksi,"UPDATE barang SET stok=stok+{$data['jumlah']} WHERE id_barang='{$data['id_barang']}'");

// hapus penjualan
mysqli_query($koneksi,"DELETE FROM penjualan WHERE id_penjualan='$id'");
header("Location: penjualan.php");
exit();
?>

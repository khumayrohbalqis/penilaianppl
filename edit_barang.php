<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'gudang') {
    header("Location: ../login.php");
    exit();
}
include __DIR__ . "/../includes/koneksi.php";

$id    = $_GET['id_barang'];
$nama  = $_GET['nama'];
$harga = $_GET['harga'];

mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga=$harga WHERE id_barang=$id");
header("Location: index.php");
exit();
?>

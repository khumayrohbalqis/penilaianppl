<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'gudang') {
    header("Location: ../login.php");
    exit();
}
include __DIR__ . "/../includes/koneksi.php";

$id_barang = $_GET['id_barang'];
$stok_baru = $_GET['stok_baru'];

mysqli_query($koneksi, "UPDATE barang SET stok=$stok_baru WHERE id_barang=$id_barang");
header("Location: index.php");
exit();
?>

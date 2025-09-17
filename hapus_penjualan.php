<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT id_barang,jumlah FROM penjualan WHERE id_penjualan=$id"));
mysqli_query($koneksi,"UPDATE barang SET stok=stok+".$data['jumlah']." WHERE id_barang=".$data['id_barang']);
mysqli_query($koneksi,"DELETE FROM penjualan WHERE id_penjualan=$id");

header("Location: penjualan.php");
?>

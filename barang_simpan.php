<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include __DIR__ . "/../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    $sql = "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', $harga, $stok)";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: barang.php?status=sukses");
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
} else {
    header("Location: barang.php");
    exit();
}

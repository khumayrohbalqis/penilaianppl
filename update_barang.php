<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'owner'){
    header("Location: ../login.php");
    exit();
}
include "../includes/koneksi.php";

if(isset($_GET['id_barang'], $_GET['nama'], $_GET['harga'])){
    $id = $_GET['id_barang'];
    $nama = $_GET['nama'];
    $harga = $_GET['harga'];

    mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga=$harga WHERE id_barang=$id");
}
header("Location: barang.php");

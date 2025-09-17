<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'owner'){
    header("Location: ../login.php");
    exit();
}
include "../includes/koneksi.php";

if(isset($_GET['id_barang'])){
    $id = $_GET['id_barang'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang=$id");
}
header("Location: barang.php");

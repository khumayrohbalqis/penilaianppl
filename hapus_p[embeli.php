<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include __DIR__ . "/../koneksi.php";

// ambil id dari URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID pembeli tidak ditemukan!";
    header("Location: pembeli.php");
    exit();
}

$id = $_GET['id'];
$id_is_int = is_numeric($id);

// hapus data pakai prepared statement
if ($id_is_int) {
    $stmt = $koneksi->prepare("DELETE FROM pembeli WHERE id_pembeli = ?");
    $stmt->bind_param("i", $id);
} else {
    $stmt = $koneksi->prepare("DELETE FROM pembeli WHERE id_pembeli = ?");
    $stmt->bind_param("s", $id);
}

if ($stmt->execute()) {
    $_SESSION['success'] = "Data pembeli berhasil dihapus";
} else {
    $_SESSION['error'] = "Gagal menghapus data: " . $stmt->error;
}

header("Location: pembeli.php");
exit();
?>

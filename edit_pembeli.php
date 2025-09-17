<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include __DIR__ . "/../koneksi.php";
include "navbar_admin.php";

// ambil id dari URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID pembeli tidak ditemukan!";
    header("Location: pembeli.php");
    exit();
}

$id = $_GET['id'];

// cek tipe data id_pembeli di database
$id_is_int = is_numeric($id);

// ambil data pembeli berdasarkan id
if ($id_is_int) {
    $stmt = $koneksi->prepare("SELECT * FROM pembeli WHERE id_pembeli = ?");
    $stmt->bind_param("i", $id);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM pembeli WHERE id_pembeli = ?");
    $stmt->bind_param("s", $id);
}
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Data pembeli tidak ditemukan!";
    header("Location: pembeli.php");
    exit();
}

$data = $result->fetch_assoc();

// proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    if ($id_is_int) {
        $stmt_update = $koneksi->prepare("UPDATE pembeli SET nama_pembeli = ?, alamat = ?, no_hp = ? WHERE id_pembeli = ?");
        $stmt_update->bind_param("sssi", $nama, $alamat, $no_hp, $id);
    } else {
        $stmt_update = $koneksi->prepare("UPDATE pembeli SET nama_pembeli = ?, alamat = ?, no_hp = ? WHERE id_pembeli = ?");
        $stmt_update->bind_param("ssss", $nama, $alamat, $no_hp, $id);
    }

    if ($stmt_update->execute()) {
        $_SESSION['success'] = "Data berhasil diupdate";
    } else {
        $_SESSION['error'] = "Data gagal diupdate: " . $stmt_update->error;
    }
    header("Location: edit_pembeli.php?id=$id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Edit Data Pembeli</h2>

    <?php
    // flash notification SweetAlert
    if(isset($_SESSION['success'])) {
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '".$_SESSION['success']."',
                confirmButtonText: 'OK'
            });
        });
        </script>";
        unset($_SESSION['success']);
    }

    if(isset($_SESSION['error'])) {
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: '".$_SESSION['error']."',
                confirmButtonText: 'OK'
            });
        });
        </script>";
        unset($_SESSION['error']);
    }
    ?>

    <form method="post" class="mt-3">
        <div class="mb-3">
            <label>Nama Pembeli</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama_pembeli']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($data['alamat']); ?>" required>
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="pembeli.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>

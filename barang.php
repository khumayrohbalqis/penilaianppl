<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Owner</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
    <h2>Data Barang</h2>
    <a href="barang_tambah_owner.php" class="btn btn-primary mb-3">+ Tambah Barang</a>
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $sql = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
        while($d = mysqli_fetch_array($sql)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_barang']; ?></td>
            <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
            <td><?= $d['stok']; ?></td>
            <td>
                <a href="barang_edit_owner.php?id=<?= $d['id_barang']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="barang_hapus_owner.php?id=<?= $d['id_barang']; ?>" 
                   class="btn btn-sm btn-danger" 
                   onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

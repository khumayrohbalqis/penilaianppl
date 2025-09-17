<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembeli (Owner)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
    <h2>Data Pembeli</h2>
    <a href="pembeli_tambah_owner.php" class="btn btn-primary mb-3">+ Tambah Pembeli</a>
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Pembeli</th>
            <th>Alamat</th>
            <th>No Hp</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $sql = mysqli_query($koneksi, "SELECT * FROM pembeli ORDER BY id_pembeli DESC");
        while($d = mysqli_fetch_array($sql)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_pembeli']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['no_hp']; ?></td>
            <td>
                <a href="pembeli_edit_owner.php?id=<?= $d['id_pembeli']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="pembeli_hapus_owner.php?id=<?= $d['id_pembeli']; ?>" 
                   class="btn btn-sm btn-danger" 
                   onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

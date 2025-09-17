<?php
include "koneksi.php";

// ambil keyword search
$keyword = isset($_GET['search']) ? $_GET['search'] : "";

// query data
if ($keyword != "") {
    $query = "SELECT * FROM pembeli WHERE nama_pembeli LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM pembeli";
}
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #e6f0fa; /* biru muda lembut */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background: #f7f9fc; /* abu-abu muda */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #1e3a8a; /* biru tua */
            margin-bottom: 25px;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #a0aec0;
        }
        .btn-custom {
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-custom:hover {
            opacity: 0.9;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        .table th {
            background-color: #1e40af;
            color: #fff;
        }
        .table tr:nth-child(even) {
            background-color: #dbeafe;
        }
        .table tr:hover {
            background-color: #93c5fd;
        }
        .modal-header {
            background-color: #1e3a8a;
            color: #fff;
        }
        .modal-footer .btn {
            border-radius: 6px;
        }
    </style>
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-5">
    <h2>Data Pembeli</h2>
    
    <!-- form search -->
    <form class="d-flex mb-4" method="GET" action="">
        <input class="form-control me-2" type="text" name="search" placeholder="Cari nama..." value="<?= $keyword; ?>">
        <button class="btn btn-primary btn-custom" type="submit">Cari</button>
        <a href="tambah_pembeli.php" class="btn btn-success btn-custom ms-2">Tambah Data Pembeli</a>
    </form>

    <!-- tabel -->
    <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id_pembeli']; ?></td>
            <td><?= $row['nama_pembeli']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td>
                <button class="btn btn-info btn-sm btn-custom" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id_pembeli']; ?>">Detail</button>
            </td>
        </tr>

        <!-- Modal -->
        <div class="modal fade" id="modal<?= $row['id_pembeli']; ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row['id_pembeli']; ?>" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalLabel<?= $row['id_pembeli']; ?>">Detail Pembeli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>ID:</strong> <?= $row['id_pembeli']; ?></li>
                    <li class="list-group-item"><strong>Nama:</strong> <?= $row['nama_pembeli']; ?></li>
                    <li class="list-group-item"><strong>Alamat:</strong> <?= $row['alamat']; ?></li>
                    <li class="list-group-item"><strong>No HP:</strong> <?= $row['no_hp']; ?></li>
                </ul>
              </div>
              <div class="modal-footer">
                <a class="btn btn-warning btn-sm btn-custom" href="edit_pembeli.php?id=<?= $row['id_pembeli']; ?>">Edit</a>
                <a class="btn btn-danger btn-sm btn-custom" href="hapus_pembeli.php?id=<?= $row['id_pembeli']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                <button type="button" class="btn btn-secondary btn-sm btn-custom" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

        <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

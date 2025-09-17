<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data penjualan
$query = "SELECT p.id_penjualan, p.id_pembeli, p.id_barang, pb.nama_pembeli, b.nama_barang, b.harga, 
                 b.stok, p.jumlah, p.total_harga, p.tanggal
          FROM penjualan p
          JOIN pembeli pb ON p.id_pembeli = pb.id_pembeli
          JOIN barang b ON p.id_barang = b.id_barang
          WHERE p.id_penjualan = $id";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

// ambil data pembeli & barang
$pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli");
$barang  = mysqli_query($koneksi, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { 
    background-color: #f4f6f9; 
    font-family: 'Poppins', sans-serif; 
}
.container { margin-top: 50px; }
h2 { 
    color: #0d6efd; 
    font-weight: 600; 
    margin-bottom: 30px;
    text-align: center;
}
.card { 
    border-radius: 15px; 
    border: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
}
.table th { 
    background-color: #0d6efd; 
    color: white; 
    text-align: center;
}
.table td { vertical-align: middle; }
.btn-custom { 
    border-radius: 10px; 
    font-weight: 500; 
    transition: all 0.2s ease;
}
.btn-custom:hover {
    transform: scale(1.05);
}
.total-harga { 
    font-size: 1.25rem; 
    font-weight: 600; 
    color: #198754;
}
</style>
</head>
<body>
<?php include __DIR__ . "/includes/koneksi.php";
include __DIR__ . "/includes/navbar.php"; ?>

<div class="container">
    <h2>Detail Penjualan</h2>

    <div class="card p-4 mb-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>ID Penjualan:</strong> <?= $row['id_penjualan']; ?><br>
                <strong>Pembeli:</strong> <?= $row['nama_pembeli']; ?><br>
                <strong>Barang:</strong> <?= $row['nama_barang']; ?>
            </div>
            <div class="col-md-6">
                <strong>Jumlah:</strong> <?= $row['jumlah']; ?><br>
                <strong>Total Harga:</strong> <span class="total-harga">Rp <?= number_format($row['total_harga'],0,',','.'); ?></span><br>
                <strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
            </div>
        </div>

        <div class="mb-3 text-center">
            <button class="btn btn-warning btn-custom me-2" data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
            <button class="btn btn-danger btn-custom me-2" onclick="hapusPenjualan(<?= $row['id_penjualan']; ?>)">Hapus</button>
            <a href="penjualan.php" class="btn btn-secondary btn-custom">Kembali</a>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="update_penjualan.php" class="modal-content">
          <div class="modal-header bg-warning text-white">
            <h5 class="modal-title">Edit Penjualan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id_penjualan" value="<?= $row['id_penjualan']; ?>">

            <div class="mb-3">
              <label>Pembeli</label>
              <select name="id_pembeli" class="form-select" required>
                <?php
                mysqli_data_seek($pembeli,0);
                while($pb = mysqli_fetch_assoc($pembeli)){
                    $sel = ($pb['id_pembeli']==$row['id_pembeli'])?'selected':'';
                    echo "<option value='".$pb['id_pembeli']."' $sel>".$pb['nama_pembeli']."</option>";
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label>Barang</label>
              <select name="id_barang" class="form-select" required>
                <?php
                mysqli_data_seek($barang,0);
                while($br = mysqli_fetch_assoc($barang)){
                    $sel = ($br['id_barang']==$row['id_barang'])?'selected':'';
                    echo "<option value='".$br['id_barang']."' $sel>".$br['nama_barang']." (Stok: ".$br['stok'].")</option>";
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label>Jumlah</label>
              <input type="number" name="jumlah" class="form-control" min="1" value="<?= $row['jumlah']; ?>" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-custom" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning btn-custom">Update</button>
          </div>
        </form>
      </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function hapusPenjualan(id){
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data akan terhapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location.href='hapus_penjualan.php?id='+id;
        }
    })
}
</script>
</body>
</html>

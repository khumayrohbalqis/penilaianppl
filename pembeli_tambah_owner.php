<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_pembeli'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi, "INSERT INTO pembeli (nama_pembeli, alamat, no_hp) 
                            VALUES ('$nama','$alamat','$no_hp')");

    header("Location: pembeli.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pembeli</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Tambah Pembeli</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Pembeli</label>
      <input type="text" name="nama_pembeli" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>No Hp</label>
      <input type="text" name="no_hp" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="pembeli.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>

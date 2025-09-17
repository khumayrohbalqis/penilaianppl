<?php
include "../koneksi.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli='$id'");
$data = mysqli_fetch_assoc($q);

if(isset($_POST['update'])){
    $nama = $_POST['nama_pembeli'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi, "UPDATE pembeli 
                            SET nama_pembeli='$nama', alamat='$alamat', no_hp='$no_hp' 
                            WHERE id_pembeli='$id'");

    header("Location: pembeli.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pembeli</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "navbar_owner.php"; ?>

<div class="container mt-4">
  <h2>Edit Pembeli</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Pembeli</label>
      <input type="text" name="nama_pembeli" class="form-control" value="<?= $data['nama_pembeli']; ?>" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
    </div>
    <div class="mb-3">
      <label>No Hp</label>
      <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="pembeli.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>

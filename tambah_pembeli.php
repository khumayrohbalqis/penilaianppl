<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    // ambil & rapikan input
    $nama   = trim($_POST['nama_pembeli']);
    $alamat = trim($_POST['alamat']);
    $no_hp  = trim($_POST['no_hp']);

    // validasi sederhana
    if ($nama === "" || $alamat === "" || $no_hp === "") {
        $error = "Semua field wajib diisi.";
    } else {
        // simpan ke DB
        $query = mysqli_query(
            $koneksi,
            "INSERT INTO pembeli (nama_pembeli, alamat, no_hp) VALUES ('$nama', '$alamat', '$no_hp')"
        );

        if ($query) {
            // langsung redirect biar cepat, tanpa alert
            header("Location: pembeli.php");
            exit;
        } else {
            $error = "Gagal tambah: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembeli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Pembeli</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label">Nama Pembeli</label>
                    <input type="text" name="nama_pembeli" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS (opsional, untuk komponen tertentu) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include "../koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pembeli WHERE id_pembeli='$id'");
header("Location: pembeli.php");
exit();
?>

<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    // cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='register.php';</script>";
        exit;
    }

    // simpan ke db
    $query = "INSERT INTO users (nama, username, password, role) 
              VALUES ('$nama', '$username', '$password', '$role')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi berhasil, silakan login!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location='register.php';</script>";
    }
} else {
    header("Location: register.php");
    exit;
}

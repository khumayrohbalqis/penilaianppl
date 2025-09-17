<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // arahkan berdasarkan role
        if ($user['role'] == 'admin') {
            header("Location: admin/index.php");
        } elseif ($user['role'] == 'kasir') {
            header("Location: kasir/index.php");
        } elseif ($user['role'] == 'gudang') {
            header("Location: gudang/index.php");
        } elseif ($user['role'] == 'owner') {
            header("Location: owner/index.php");
        } elseif ($user['role'] == 'pembeli'){
            header(header: "Location: pembeli/index.php" );
        }
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #3c99c4de, #7dd7e78e, #226fa7c0);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Segoe UI", sans-serif;
        }
        .login-box {
            background: #2481ac88;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            width: 400px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #364a5fff;
        }
        .form-label {
            font-weight: 500;
            color: #34495e;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-custom {
            background: #0c324dff;
            color: #c7ffffff;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #2980b9;
        }
        .login-box p {
            text-align: center;
            margin-top: 15px;
            color: #555;
        }
        .login-box a {
            text-decoration: none;
            color: #f1f9ffff;
            font-weight: 500;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-custom w-100">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>

<?php
session_start();
include "koneksi.php";

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$error = "";

// Kalau sudah login → tampilkan tombol logout atau redirect
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    $logged_in_user = $_SESSION['username'];
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password=MD5('$password')";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // simpan data ke session
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['id_pembeli'] = $row['id_pembeli']; // null kalau admin/superadmin

        // arahkan sesuai role
        if ($row['role'] == 'super admin') {
            header("Location: pembeli.php");
        } elseif ($row['role'] == 'admin') {
            header("Location: barang.php");
        } elseif ($row['role'] == 'kasir' || $row['role'] == 'inventory') {
            header("Location: index.php");
        } else {
            header("Location: riwayat.php");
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f1c40f;
            font-family: Arial, sans-serif;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            width: 350px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-login {
            background: #2c3e50;
            color: #fff;
        }
        .btn-login:hover {
            background: #34495e;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if ($error != ""): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($logged_in_user)): ?>
            <div class="alert alert-success">
                Anda sudah login sebagai <b><?= $logged_in_user ?></b>.
            </div>
            <a href="login.php?logout=1" class="btn btn-danger w-100 mb-2">Logout</a>
            <a href="index.php" class="btn btn-secondary w-100">Kembali ke Index</a>
        <?php else: ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-login w-100 mb-2">Login</button>
                <a href="index.php" class="btn btn-secondary w-100">Kembali ke Index</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

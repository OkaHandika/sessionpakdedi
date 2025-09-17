<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM barang WHERE id_barang='$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $barang = mysqli_fetch_assoc($result);
    } else {
        echo "Data barang tidak ditemukan!";
        exit;
    }
} else {
    echo "ID barang tidak diberikan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: #2c3e50;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: #ecf0f1;
            font-size: 16px;
            padding: 8px 14px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            background: #3498db;
            color: #fff;
        }

        .content {
            padding: 40px;
        }

        .detail-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .detail-box h2 {
            margin-top: 0;
            color: #3498db;
        }

        .detail-box p {
            font-size: 16px;
            margin: 8px 0;
        }

        a.btn {
            display: inline-block;
            padding: 8px 14px;
            margin: 5px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
        }
        .btn-edit {
             background: #f39c12; 
        }
        .btn-hapus { 
            background: #e74c3c;
        }
        .btn-back { 
            background: #2980b9; 
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Oka Thrift Babakan</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pembeli.php">Pembeli</a></li>
            <li><a href="barang.php" class="active">Barang</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="detail-box">
            <h2>Detail Barang</h2>
            <p><strong>ID Barang:</strong> <?= $barang['id_barang']; ?></p>
            <p><strong>Nama Barang:</strong> <?= $barang['nama_barang']; ?></p>
            <p><strong>Stok:</strong> <?= $barang['stok']; ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></p>

            <a class="btn btn-edit" href="edit.php?id=<?= $barang['id_barang']; ?>">Edit</a>
            <a class="btn btn-hapus" href="hapus.php?id=<?= $barang['id_barang']; ?>" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
            <a class="btn btn-back" href="barang.php">Kembali</a>
        </div>
    </div>
</body>
</html>

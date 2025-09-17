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

if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $update = mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', stok='$stok', harga='$harga' WHERE id_barang='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='barang.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        body { 
            font-family: Arial, sans-serif; background: #f4f6f9; 
        }
        .form-box {
            width: 400px; margin: 50px auto; background: #fff;
            padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { 
            text-align: center; color: #3498db; 
        }
        label { 
            display: block; margin: 10px 0 5px; 
        }
        input {
            width: 100%; padding: 8px; border: 1px solid #ccc;
            border-radius: 5px; margin-bottom: 15px;
        }
        button {
            background: #27ae60; color: #fff; border: none;
            padding: 10px 15px; border-radius: 5px; cursor: pointer;
        }
        button:hover { 
            background: #2ecc71; 
        }
        a {
             display: inline-block; margin-top: 10px; text-decoration: none; color: #2980b9; 
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Barang</h2>
        <form method="post">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $barang['nama_barang']; ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $barang['stok']; ?>" required>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $barang['harga']; ?>" required>

            <button type="submit" name="update">Update</button>
        </form>
        <a href="barang.php">Kembali</a>
    </div>
</body>
</html>

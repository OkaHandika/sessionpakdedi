<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_barang'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = "INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama', '$stok', '$harga')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data barang berhasil ditambahkan!'); window.location='barang.php';</script>";
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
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
            display: inline-block; margin-top: 10px; text-decoration: none; color: #2980b9; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Barang</h2>
        <form method="post">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>

            <label>Stok</label>
            <input type="number" name="stok" required>

            <label>Harga</label>
            <input type="number" name="harga" required>

            <button type="submit" name="simpan">Simpan</button>
        </form>
        <a href="barang.php">Kembali</a>
    </div>
</body>
</html>

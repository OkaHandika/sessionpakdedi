<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_pembeli'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat_pembeli'];

    $query = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat_pembeli) 
              VALUES ('$nama', '$no_hp', '$alamat')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data pembeli berhasil ditambahkan!'); window.location='pembeli.php';</script>";
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembeli</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .form-box {
            width: 400px; margin: 50px auto; background: #fff;
            padding: 25px; border-radius: 10px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #3498db; }
        label { display: block; margin: 10px 0 5px; }
        input, textarea {
            width: 100%; padding: 8px; border: 1px solid #ccc;
            border-radius: 5px; margin-bottom: 15px;
        }
        button {
            background: #27ae60; color: #fff; border: none;
            padding: 10px 15px; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #2ecc71; }
        a { display: inline-block; margin-top: 10px; text-decoration: none; color: #2980b9; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Pembeli</h2>
        <form method="post">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required>

            <label>No HP</label>
            <input type="text" name="no_hp" required>

            <label>Alamat</label>
            <textarea name="alamat_pembeli" rows="3" required></textarea>

            <button type="submit" name="simpan">Simpan</button>
        </form>
        <a href="pembeli.php">Kembali</a>
    </div>
</body>
</html>

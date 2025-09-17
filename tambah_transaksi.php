<?php
include "koneksi.php";

// Set timezone ke WIB
date_default_timezone_set('Asia/Jakarta');

// Proses simpan
if (isset($_POST['simpan'])) {
    $id_barang   = $_POST['id_barang'];
    $id_pembeli  = $_POST['id_pembeli'];
    $jml_beli    = $_POST['jml_beli'];

    // Ambil data barang
    $qBarang = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id_barang='$id_barang'");
    $barang  = mysqli_fetch_assoc($qBarang);

    if ($barang) {
        $harga       = $barang['harga'];
        $stok        = $barang['stok'];
        $total_harga = $jml_beli * $harga;

        if ($jml_beli <= $stok) {
            // Simpan transaksi dengan tanggal & waktu sekarang
            $tgl = date('Y-m-d H:i:s');
            $sql = "INSERT INTO pembelian (id_barang, id_pembeli, jml_beli, total_harga, tgl_pembelian) 
                    VALUES ('$id_barang','$id_pembeli','$jml_beli','$total_harga','$tgl')";
            $insert = mysqli_query($conn, $sql);

            if ($insert) {
                // Kurangi stok barang
                mysqli_query($conn, "UPDATE barang SET stok = stok - $jml_beli WHERE id_barang='$id_barang'");
                echo "<script>alert('Transaksi berhasil ditambahkan!'); window.location='index.php';</script>";
            } else {
                echo "<script>alert('Gagal simpan transaksi');</script>";
            }
        } else {
            echo "<script>alert('Stok tidak mencukupi!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f4f6f9; }
        .container { width:500px; margin:50px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.2);}
        h2 { text-align:center; margin-bottom:20px; }
        label { display:block; margin:10px 0 5px; }
        select, input { width:100%; padding:8px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; }
        .btn { display:inline-block; padding:10px 18px; background:#3498db; color:#fff; border-radius:5px; border:none; cursor:pointer; font-size:14px; text-decoration:none; }
        .btn:hover { background:#2980b9; }
        .back { background:#7f8c8d; }
        .back:hover { background:#95a5a6; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Transaksi</h2>
        <form method="post">
            <label>Nama Barang</label>
            <select name="id_barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                $qBarang = mysqli_query($conn, "SELECT * FROM barang");
                while ($row = mysqli_fetch_assoc($qBarang)) {
                    echo "<option value='".$row['id_barang']."'>".$row['nama_barang']." (Rp ".number_format($row['harga'],0,',','.')." | Stok: ".$row['stok'].")</option>";
                }
                ?>
            </select>

            <label>Nama Pembeli</label>
            <select name="id_pembeli" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php
                $qPembeli = mysqli_query($conn, "SELECT * FROM pembeli");
                while ($row = mysqli_fetch_assoc($qPembeli)) {
                    echo "<option value='".$row['id_pembeli']."'>".$row['nama_pembeli']."</option>";
                }
                ?>
            </select>

            <label>Jumlah Beli</label>
            <input type="number" name="jml_beli" min="1" required>

            <button type="submit" name="simpan" class="btn">Simpan</button>
            <a href="index.php" class="btn back">Kembali</a>
        </form>
    </div>
</body>
</html>

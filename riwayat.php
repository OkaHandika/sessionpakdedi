<?php
session_start();
include "koneksi.php";

// cek apakah sudah login sebagai pembeli
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'pembeli') {
    header("Location: login.php");
    exit();
}

$id_pembeli = $_SESSION['id_pembeli'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Riwayat Transaksi Kamu</h2>
    <a href="login.php?logout=true" class="btn btn-danger mb-3">Logout</a>

    <table class="table table-bordered">
        <thead class="table-primary text-center">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah Beli</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT b.nama_barang, pb.jml_beli, pb.total_harga, pb.tgl_pembelian
                FROM pembelian pb
                JOIN barang b ON pb.id_barang = b.id_barang
                WHERE pb.id_pembeli = '$id_pembeli'
                ORDER BY pb.tgl_pembelian DESC";
        $result = mysqli_query($conn, $sql);
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama_barang']."</td>
                        <td>".$row['jml_beli']."</td>
                        <td>Rp ".number_format($row['total_harga'],0,',','.')."</td>
                        <td>".$row['tgl_pembelian']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>Belum ada transaksi</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>

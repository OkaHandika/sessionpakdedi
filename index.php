<?php
session_start();
if (!isset($_SESSION['username']) || 
   ($_SESSION['role'] != 'kasir' && $_SESSION['role'] != 'inventory')) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

// Ambil keyword pencarian
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Home</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #dfd000ff;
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

        .navbar ul li a:hover,
        .navbar ul li a.active {
            background: #3498db;
            color: #fff;
        }

        .content {
            padding: 40px;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .btn {
           display:inline-block;
           padding:8px 14px;
           background:#27ae60;
           color:#fff;
           border-radius:5px;
           text-decoration:none;
        }

        .btn:hover {
            background: #2ecc71;
        }

        .search-box input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search-box button {
            padding: 8px 14px;
            border: none;
            background: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-box button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
            <div class="navbar">
            <div class="logo">Oka Thrift Babakan</div>
                <ul class="menu-left">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="pembeli.php">Pembeli</a></li>
                    <li><a href="barang.php">Barang</a></li>
                </ul>
                <ul class="menu-right">
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>


    <!-- Content -->
    <div class="content container">
        <h1>Daftar Transaksi</h1>

        <div class="action-bar">
            <a href="tambah_transaksi.php" class="btn mb-2">+ Tambah Transaksi</a>
            <div class="search-box mb-2">
                <form method="get" action="" class="d-flex">
                    <input type="text" name="keyword" placeholder="Cari barang / pembeli..." 
                        value="<?= htmlspecialchars($keyword) ?>" class="form-control me-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
        </div>

        <!-- Tabel pakai Bootstrap -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Nama Pembeli</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Jumlah Beli</th>
                        <th>Total Harga</th>
                        <th>Tanggal Pembelian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT pb.id_pembelian, b.nama_barang, p.nama_pembeli, b.harga, b.stok, 
                                   pb.jml_beli, pb.total_harga, pb.tgl_pembelian
                            FROM pembelian pb
                            JOIN barang b ON pb.id_barang = b.id_barang
                            JOIN pembeli p ON pb.id_pembeli = p.id_pembeli
                            WHERE b.nama_barang LIKE '%$keyword%' OR p.nama_pembeli LIKE '%$keyword%'
                            ORDER BY pb.id_pembelian DESC";
                    $result = mysqli_query($conn, $sql);
                    $no = 1;

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>
                                    <td>".$no++."</td>
                                    <td>".$row['nama_barang']."</td>
                                    <td>".$row['nama_pembeli']."</td>
                                    <td>Rp ".number_format($row['harga'],0,',','.')."</td>
                                    <td>".$row['stok']."</td>
                                    <td>".$row['jml_beli']."</td>
                                    <td>Rp ".number_format($row['total_harga'],0,',','.')."</td>
                                    <td>".$row['tgl_pembelian']."</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>Data tidak ditemukan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

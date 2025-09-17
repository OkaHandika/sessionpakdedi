<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli='$id'");
    $data = mysqli_fetch_assoc($sql);
    if (!$data) {
        die("Data pembeli tidak ditemukan!");
    }
} else {
    die("ID pembeli tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembeli</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }
        .card {
            max-width: 500px;
            background: #fff;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 { margin-top: 0; }
        p { margin: 8px 0; }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 14px;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }
        .back { background: #3498db; }
        .back:hover { background: #2980b9; }
        .edit { background: #f39c12; }
        .edit:hover { background: #f39c12; }
        .hapus { background: #e74c3c; }
        .hapus:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Detail Pembeli</h2>
        <p><strong>ID Pembeli:</strong> <?php echo $data['id_pembeli']; ?></p>
        <p><strong>Nama:</strong> <?php echo $data['nama_pembeli']; ?></p>
        <p><strong>No HP:</strong> <?php echo $data['no_hp']; ?></p>
        <p><strong>Alamat:</strong> <?php echo $data['alamat_pembeli']; ?></p>

        <a href="edit_pembeli.php?id=<?php echo $data['id_pembeli']; ?>" class="btn edit">Edit</a>
        <a href="hapus_pembeli.php?id=<?php echo $data['id_pembeli']; ?>" class="btn hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
        <a href="pembeli.php" class="btn back">Kembali</a>
    </div>
</body>
</html>

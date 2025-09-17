<?php
include "koneksi.php";

// cek apakah ada id
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli='$id'");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data pembeli tidak ditemukan!");
    }
} else {
    die("ID tidak ditemukan!");
}

// proses update
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_pembeli'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat_pembeli'];

    $update = mysqli_query($conn, "UPDATE pembeli SET 
                nama_pembeli='$nama',
                no_hp='$no_hp',
                alamat_pembeli='$alamat'
                WHERE id_pembeli='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='detail_pembeli.php?id=$id';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: ".mysqli_error($conn)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pembeli</title>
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
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 14px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #1e8449; }
        a {
            display:inline-block;
            margin-top:10px;
            padding:8px 14px;
            background:#3498db;
            color:#fff;
            border-radius:5px;
            text-decoration:none;
        }
        a:hover { background:#2980b9; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Pembeli</h2>
        <form method="POST">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" value="<?php echo $data['nama_pembeli']; ?>" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" required>

            <label>Alamat</label>
            <textarea name="alamat_pembeli" rows="3" required><?php echo $data['alamat_pembeli']; ?></textarea>

            <button type="submit" name="update">Update</button>
        </form>
        <a href="detail_pembeli.php?id=<?php echo $id; ?>">Batal</a>
    </div>
</body>
</html>

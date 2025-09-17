<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $hapus = mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='barang.php';</script>";
    } else {
        echo "Gagal hapus: " . mysqli_error($conn);
    }
} else {
    echo "ID barang tidak diberikan!";
}
?>

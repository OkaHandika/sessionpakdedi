<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli='$id'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: ".mysqli_error($conn)."'); window.location='pembeli.php';</script>";
    }
} else {
    die("ID tidak ditemukan!");
}
?>

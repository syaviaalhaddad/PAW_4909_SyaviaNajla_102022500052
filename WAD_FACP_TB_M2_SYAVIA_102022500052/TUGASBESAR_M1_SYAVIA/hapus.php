<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Hapus data pelanggan
    $query_hapus = "DELETE FROM tb_pelanggan WHERE id = $id";

    if (mysqli_query($koneksi, $query_hapus)) {
        header("Location: index.php?pesan=hapus_berhasil");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
        echo "<br><a href='index.php'>Kembali ke Halaman Utama</a>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
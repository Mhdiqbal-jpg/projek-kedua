<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Jalankan query hapus
$sql = $koneksi->query("DELETE FROM pupuk WHERE id='$id'");

if ($sql) {
    echo "<script>alert('Data pupuk berhasil dihapus!'); window.location='tampil_pupuk.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='tampil_pupuk.php';</script>";
}
?>
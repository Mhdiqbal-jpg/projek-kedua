<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Jalankan query hapus
$sql = $koneksi->query("DELETE FROM racun WHERE id_racun='$id'");

if ($sql) {
    echo "<script>alert('Data racun berhasil dihapus!');window.location='tampil-racun.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data: ".$koneksi->error."');window.location='tampil-racun.php';</script>";
}
?>
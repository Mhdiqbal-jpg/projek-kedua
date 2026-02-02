<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Pupuk</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="text-center">Form Tambah Pupuk</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>Kode Pupuk</label>
            <input type="text" name="kode_pupuk" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Pupuk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="sak">
        </div>
        <div class="form-group">
            <label>Berat per Satuan (kg)</label>
            <input type="number" step="0.01" name="berat_per_satuan" class="form-control">
        </div>
        <div class="form-group">
            <label>Produsen</label>
            <input type="text" name="produsen" class="form-control">
        </div>
        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control">
        </div>
        <br>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="tampil.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kode_pupuk      = $_POST['kode_pupuk'];
    $nama            = $_POST['nama'];
    $jenis           = $_POST['jenis'];
    $deskripsi       = $_POST['deskripsi'];
    $harga           = $_POST['harga'];
    $stok            = $_POST['stok'];
    $satuan          = $_POST['satuan'];
    $berat_per_satuan= $_POST['berat_per_satuan'];
    $produsen        = $_POST['produsen'];
    $tanggal_masuk   = $_POST['tanggal_masuk'];

    $sql = $koneksi->query("INSERT INTO pupuk 
        (kode_pupuk, nama, jenis, deskripsi, harga, stok, satuan, berat_per_satuan, produsen, tanggal_masuk) 
        VALUES 
        ('$kode_pupuk','$nama','$jenis','$deskripsi','$harga','$stok','$satuan','$berat_per_satuan','$produsen','$tanggal_masuk')");

    if ($sql) {
        echo "<script>alert('Data pupuk berhasil ditambahkan!'); window.location='tampil_pupuk.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>
</body>
</html>
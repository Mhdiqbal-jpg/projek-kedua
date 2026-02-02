<!DOCTYPE html>
<html>
<head>
    <title>Tambah Racun</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_racun = $_POST['nama_racun'];
    $deskripsi  = $_POST['deskripsi'];
    $harga      = $_POST['harga'];

    $sql = "INSERT INTO racun (nama_racun, deskripsi, harga) VALUES ('$nama_racun', '$deskripsi', '$harga')";
    if ($koneksi->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Data racun berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $koneksi->error . "</div>";
    }
}
?>

<div class="container" style="margin-top:80px;">
    <h2 class="text-center">Tambah Data Racun</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nama_racun">Nama Racun</label>
            <input type="text" class="form-control" id="nama_racun" name="nama_racun" required>
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="tampil-racun.php" class="btn btn-default">Kembali</a>
    </form>
</div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
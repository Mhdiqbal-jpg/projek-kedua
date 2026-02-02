<!DOCTYPE html>
<html>
<head>
    <title>Edit Racun</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="dashboard.php">TOKO PUPUK SEJAHTERA</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
            <li><a href="dashboard.php"><span class="glyphicon glyphicon-home"></span> Dashboard</a></li>
            <li><a href="tampil-racun.php"><span class="glyphicon glyphicon-fire"></span> Data Racun</a></li>
            <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
        </ul>
    </div>
</nav>

<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data racun berdasarkan ID
$sql = $koneksi->query("SELECT * FROM racun WHERE id_racun='$id'") or die($koneksi->error);
$data = $sql->fetch_assoc();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_racun = $_POST['nama_racun'];
    $deskripsi  = $_POST['deskripsi'];
    $harga      = $_POST['harga'];

    $update = $koneksi->query("UPDATE racun SET 
        nama_racun='$nama_racun',
        deskripsi='$deskripsi',
        harga='$harga'
        WHERE id_racun='$id'");

    if ($update) {
        echo "<div class='alert alert-success text-center'>Data racun berhasil diperbarui!</div>";
        echo "<meta http-equiv='refresh' content='1;url=tampil-racun.php'>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $koneksi->error . "</div>";
    }
}
?>

<div class="container" style="margin-top:80px;">
    <h2 class="text-center">Edit Data Racun</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nama_racun">Nama Racun</label>
            <input type="text" class="form-control" id="nama_racun" name="nama_racun" 
                   value="<?= $data['nama_racun']; ?>" required>
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?= $data['deskripsi']; ?></textarea>
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" class="form-control" id="harga" name="harga" 
                   value="<?= $data['harga']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="tampil-racun.php" class="btn btn-default">Kembali</a>
    </form>
</div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
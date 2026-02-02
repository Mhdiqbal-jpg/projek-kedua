<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data pupuk berdasarkan ID
$sql = $koneksi->query("SELECT * FROM pupuk WHERE id='$id'") or die($koneksi->error);
$data = $sql->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Pupuk</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="text-center">Form Edit Pupuk</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>Kode Pupuk</label>
            <input type="text" name="kode_pupuk" class="form-control" value="<?= $data['kode_pupuk']; ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Pupuk</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control" value="<?= $data['jenis']; ?>">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= $data['deskripsi']; ?></textarea>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="<?= $data['satuan']; ?>">
        </div>
        <div class="form-group">
            <label>Berat per Satuan (kg)</label>
            <input type="number" step="0.01" name="berat_per_satuan" class="form-control" value="<?= $data['berat_per_satuan']; ?>">
        </div>
        <div class="form-group">
            <label>Produsen</label>
            <input type="text" name="produsen" class="form-control" value="<?= $data['produsen']; ?>">
        </div>
        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="<?= $data['tanggal_masuk']; ?>">
        </div>
        <br>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="tampil_pupuk.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if (isset($_POST['update'])) {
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

    $sql_update = $koneksi->query("UPDATE pupuk SET 
        kode_pupuk='$kode_pupuk',
        nama='$nama',
        jenis='$jenis',
        deskripsi='$deskripsi',
        harga='$harga',
        stok='$stok',
        satuan='$satuan',
        berat_per_satuan='$berat_per_satuan',
        produsen='$produsen',
        tanggal_masuk='$tanggal_masuk'
        WHERE id='$id'");

    if ($sql_update) {
        echo "<script>alert('Data pupuk berhasil diperbarui!'); window.location='tampil_pupuk.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>
</body>
</html>
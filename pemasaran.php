<?php
// panggil koneksi
include "koneksi.php";

// Proses simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama'])) {
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp         = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pesanan       = mysqli_real_escape_string($conn, $_POST['pesanan']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jumlah_barang = mysqli_real_escape_string($conn, $_POST['jumlah_barang']);
    $barang        = mysqli_real_escape_string($conn, $_POST['barang']);

    $sql = "INSERT INTO pemasaran (nama, no_hp, pesanan, alamat, jumlah_barang, barang) 
            VALUES ('$nama', '$no_hp', '$pesanan', '$alamat', '$jumlah_barang', '$barang')";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Pesanan berhasil disimpan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $sql_delete = "DELETE FROM pemasaran WHERE id = $id";
    if (mysqli_query($conn, $sql_delete)) {
        echo "<div class='alert alert-success'>Pesanan berhasil dihapus!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="dashboard.php">TOKO PUPUK SEJAHTERA</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="dashboard.php"><span class="glyphicon glyphicon-home"></span> Dashboard</a></li>
                <li><a href="tampil_pupuk.php"><span class="glyphicon glyphicon-leaf"></span> Data Pupuk</a></li>
                <li><a href="tampil-racun.php"><span class="glyphicon glyphicon-fire"></span> Data Racun</a></li>
                <li><a href="pemasaran.php"><span class="glyphicon glyphicon-tags"></span> Data Pesanan</a></li>
                <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<br><br><br>
<div class="container">
    <h2 class="text-center">Daftar Pesanan</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Pesanan</th>
                <th>Alamat</th>
                <th>Jumlah Barang</th>
                <th>Barang</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM pemasaran ORDER BY id DESC");
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['no_hp']."</td>
                        <td>".$row['pesanan']."</td>
                        <td>".$row['alamat']."</td>
                        <td>".$row['jumlah_barang']."</td>
                        <td>".$row['barang']."</td>
                        <td>".$row['tanggal']."</td>
                        <td>
                            <a href='pemasaran.php?hapus=".$row['id']."' 
                               class='btn btn-danger btn-sm' 
                               onclick=\"return confirm('Yakin ingin menghapus pesanan ini?');\">
                               Hapus
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pupuk (Admin)</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle Nav</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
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

<?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Pupuk</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-pupuk.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Pupuk
        </a>
    </div>

   <table id="dataTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Berat</th>
            <th>Produsen</th>
            <th>Tanggal Masuk</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $sql = $conn->query("SELECT * FROM pupuk ORDER BY id ASC") or die($koneksi->error);
        while ($row = $sql->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['kode_pupuk']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jenis']; ?></td>
            <td><?= $row['deskripsi']; ?></td>
            <td>Rp<?= number_format($row['harga'],0,',','.'); ?></td>
            <td><?= $row['stok']; ?></td>
            <td><?= $row['satuan']; ?></td>
            <td><?= $row['berat_per_satuan']; ?> kg</td>
            <td><?= $row['produsen']; ?></td>
            <td><?= $row['tanggal_masuk']; ?></td>
            <td>
                <a href="edit-pupuk.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus-pupuk.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Yakin hapus data ini?')"
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="DataTables/datatables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>

</body>
</html>
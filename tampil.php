<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TOKO PUPUK SEJAHTERA</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="bootstrap/css/styles.css" rel="stylesheet">
	<style>
      body {
        padding-top: 60px;
      }

       * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            min-height: 50vh;
        }
         .image-container {
            border-radius: 50%;
            padding: 2rem;
        }

        .main-image {
            width: 100%;
            max-width: 1500px;
            height: 465px;
            object-fit: cover;
            border-radius: 15px;
        }
	</style>
  </head>
  <body>
	<!-- Awal script Navbar -->
    <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php">TOKO PUPUK SEJAHTERA</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li class="active">
			<ul class="nav navbar-nav navbar-right">
    <li>
        <a href="index.php">
            <span class="glyphicon glyphicon-home"></span> Home 
            <span class="sr-only">(current)</span>
        </a>
    </li>
    <li>
        <a href="new.php">
            <span class="glyphicon glyphicon-leaf"></span> Produk
        </a>
    </li>
    <li>
        <a href="pemasaran-user.php">
            <span class="glyphicon glyphicon-shopping-cart"></span> Pesanan
        </a>
    </li>
    <li>
        <a href="tampil.php">
            <span class="glyphicon glyphicon-list-alt"></span> Produk
        </a>
    </li>
    <li>
        <a href="login.php">
            <span class="glyphicon glyphicon-lock"></span> Admin
        </a>
    </li>
</ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->

<?php include 'koneksi.php'; ?>    

<div class="container mt-4">
    <br> 
  
    <center><h1>Data Pupuk</h1></center>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Kode Pupuk</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Berat</th>
            <th>Produsen</th>
      
        </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
      $sql = $conn->query("SELECT * FROM pupuk ORDER BY id ASC") or die($conn->error);   while($row = $sql->fetch_assoc()){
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
          
        </tr>
        <?php } ?>
        </tbody>
    </table>
    <br>
    <center><a href="pemasaran.php" class="btn btn-success">Beli Pupuk</a></center>


    <br><br>
    <!-- Tambahan: Data Racun -->
    <center><h1>Data Herbisida/Racun Rumput</h1></center>

    <table id="dataTableRacun" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Racun</th>
            <th>Deskripsi</th>
            <th>Harga</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $sqlRacun = $conn->query("SELECT * FROM racun ORDER BY id_racun ASC") or die($koneksi->error);
        while($row = $sqlRacun->fetch_assoc()){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_racun']; ?></td>
            <td><?= $row['deskripsi']; ?></td>
            <td>Rp<?= number_format($row['harga'],0,',','.'); ?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

    <br>
    <center><a href="pemasaran.php" class="btn btn-success">Beli Racun</a></center>

</div>
    
	<div class="container">
        <div class="row">
            <div class="col-4 text-center mb-4">
                <h1>Kontak Kami</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center mb-3">
                <h2><span class="glyphicon glyphicon-home"></span> Alamat</h2>
                <p>Jl.Lintas Medan Banda Aceh,Dusun II Desa Batu Malenggang <br>Sumatra, Indonesia</p>
            </div>
            <div class="col-md-4 text-center mb-3">
                <h2><span class="glyphicon glyphicon-earphone"></span> Telepon</h2>
                <p>082275847211</p>
            </div>
            <div class="col-md-4 text-center mb-3">
                <h2><span class="glyphicon glyphicon-envelope"></span> Email</h2>
                <p>sandhell14@gmail.com</p>
            </div>
        </div>
    </div>
</div>
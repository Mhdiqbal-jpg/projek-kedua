<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp         = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pesanan       = mysqli_real_escape_string($conn, $_POST['pesanan']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jumlah_barang = mysqli_real_escape_string($conn, $_POST['jumlah_barang']);
    $barang        = mysqli_real_escape_string($conn, $_POST['barang']);

    $sql = "INSERT INTO pemasaran (nama, no_hp, pesanan, alamat, jumlah_barang, barang) 
            VALUES ('$nama', '$no_hp', '$pesanan', '$alamat', '$jumlah_barang', '$barang')";

    if ($conn->query($sql)) {
        // Redirect ke halaman sukses atau daftar pesanan
        header("Location: sukses.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>
                ❌ Terjadi kesalahan: " . $conn->error . "
              </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan - TOKO PUPUK SEJAHTERA</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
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
        <a href="pemasaran.php">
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
    <br><br><br><br>
<div class="container">
    <h2 class="text-center">Form Pesanan</h2>
    <form action="pemasaran-user.php" method="post">
        <!-- Data Diri -->
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Pesan</label>
            <textarea name="pesanan" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Jumlah Barang</label>
            <input type="number" name="jumlah_barang" class="form-control" required>
        </div>

        <!-- Pilihan Barang -->
        <h4 class="mt-4">Pilih Barang</h4>
        <div class="row">
            <!-- Pupuk -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Petro Abu-abu</h5>
                        <p class="card-text">Harga: Rp. 300.000</p>
                        <input type="radio" name="barang" value="Pupuk Petro Abu-abu - Rp. 300.000" required> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Petro Hijau</h5>
                        <p class="card-text">Harga: Rp. 280.000</p>
                        <input type="radio" name="barang" value="Pupuk Petro Hijau - Rp. 280.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Ponska</h5>
                        <p class="card-text">Harga: Rp. 450.000</p>
                        <input type="radio" name="barang" value="Pupuk Ponska - Rp. 450.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Ponska Plus</h5>
                        <p class="card-text">Harga: Rp. 500.000</p>
                        <input type="radio" name="barang" value="Pupuk Ponska Plus - Rp. 500.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Petro Nitrat</h5>
                        <p class="card-text">Harga: Rp. 250.000</p>
                        <input type="radio" name="barang" value="Pupuk Petro Nitrat - Rp. 250.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pupuk Petro Hitam</h5>
                        <p class="card-text">Harga: Rp. 200.000</p>
                        <input type="radio" name="barang" value="Pupuk Petro Hitam - Rp. 200.000"> Pilih
                    </div>
                </div>
            </div>

            <!-- Racun -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Racun Roundup</h5>
                        <p class="card-text">Harga: Rp. 150.000</p>
                        <input type="radio" name="barang" value="Racun Roundup - Rp. 150.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Racun Kresna X One</h5>
                        <p class="card-text">Harga: Rp. 180.000</p>
                        <input type="radio" name="barang" value="Racun Kresna X One - Rp. 180.000"> Pilih
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Racun Gramoksun</h5>
                        <p class="card-text">Harga: Rp. 200.000</p>
                        <input type="radio" name="barang" value="Racun Gramoksun - Rp. 200.000"> Pilih
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-3">Kirim Pesanan</button>
        <button type="reset" class="btn btn-warning mt-3">Batal</button>
    </form>
</div>

</body>
</html>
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
		  </ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->


    <div class="container">
  <div id="carousel" class="carousel slide" data-ride="carousel">
    <!-- Indikator -->
    <ol class="carousel-indicators">
      <li data-target="#carousel" data-slide-to="0" class="active"></li>
      <li data-target="#carousel" data-slide-to="1"></li>
      
    </ol>

    <!-- Isi Carousel -->
    <div class="carousel-inner">
      <div class="item active">
        <img src="images/toko.webp" alt="Slide 1" class="img-responsive" style="width:100%;">
        <div class="carousel-caption">
          <h2>TOKO PUPUK SEJAHTERA</h2>
          <h4>Menjual Segala Jenis Pupuk</h4>
       
        </div>
      </div>
     
      <div class="item">
        <img src="images/kios1.webp" alt="Slide 4" class="img-responsive" style="width:100%;">
        <div class="carousel-caption">
           <h2>TOKO PUPUK SEJAHTERA</h2>
          <h4>Menjual Segala Jenis Pupuk</h4>
        
        </div>
      </div>
    </div>

    <!-- Kontrol -->
    <a class="left carousel-control" href="#carousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
    </a>
    <a class="right carousel-control" href="#carousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
    </a>
  </div>
</div>

<br><br>



    <div class="container">
      <div class="col-md-12">
        <center><h1>BARANG UNGGULAN KAMI</h1></center>
      </div>
    </div>

    <div class="col-md-4"><!-- Awal kolom kedua -->
		<img src="images/za.jpg" class="img-thumbnail img-responsive" width="300" height="200">
        <p><b>Pupuk Amonium Sulfat ZA Dengan Kualtias Terbaik </b></p>
        <center><a href="pemasaran-user.php" class="btn btn-success" target="_blank">Harga Rp360.000</a></center>
	</div>

    <div class="col-md-4">
		<img src="images/phonska15.jpg" class="img-thumbnail img-responsive" width="300" height="200">
        <p><b>Pupuk Npk Phonska Biasa Dengan Kualtias Terbaik</b></p>
        <center><a href="pemasaran-user.php" class="btn btn-success" target="_blank">Harga Rp190.000</a></center>
	</div>

    <div class="col-md-4">
		<img src="images/sp36.jpg" class="img-thumbnail img-responsive" width="300" height="200">
        <p><b>Pupuk Super fosfat Dengan Kualtias Terbaik</b></p>
        <center><a href="pemasaran-user.php" class="btn btn-success" target="_blank">Harga Rp300.000</a></center>
	</div>

	<br>
    <div class="container">
      <div class="col-md-12">
        <center><a href="pemasaran-user.php" class="btn btn-info">Beli</a></center>
      </div>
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

    <script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

  </body>
</html>
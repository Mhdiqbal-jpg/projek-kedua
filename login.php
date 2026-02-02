<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Admin</title>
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

<div class="container mt-5" style="max-width:400px;">
    <h2 class="text-center">Login Admin</h2>
    <form action="proses_login.php" method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <br>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
</div>
</body>
</html>
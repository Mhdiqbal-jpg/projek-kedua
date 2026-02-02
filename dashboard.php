<?php
session_start();
if (!isset($_SESSION['admin'])) {
    // Kalau belum login, arahkan balik ke login
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Admin</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Selamat Datang, <?= $_SESSION['admin']; ?>!</h2>
    <p>Ini adalah halaman dashboard admin.</p>

    <div class="mt-4">
        <a href="tampil_pupuk.php" class="btn btn-info">Data Pupuk</a>
        <a href="tampil-racun.php" class="btn btn-info">Data Racun</a>
        <a href="pemasaran.php" class="btn btn-info">Data Pesanan</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>


    </div>
</div>
</body>
</html>
<?php
include 'koneksi.php';
session_start();

// Ambil data dari form login
$username = $_POST['username'];
$password = ($_POST['password']); // sesuaikan dengan hash di database

// Query cek admin
$sql = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
if ($sql->num_rows > 0) {
    // Jika cocok, simpan session
    $data = $sql->fetch_assoc();
    $_SESSION['admin'] = $data['username'];
    $_SESSION['id_admin'] = $data['id_admin']; // simpan juga id_admin

    // Arahkan ke dashboard
    header("Location: dashboard.php");
    exit;
} else {
    // Jika gagal login
    echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
}
?>
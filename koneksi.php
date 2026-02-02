<?php
$host = "localhost";
$user = "root"; // diperbarui sesuai gambar
$pass = "";
$db   = "iqbal"; // tetap sama seperti di gambar

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

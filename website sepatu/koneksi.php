<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP password kosong
$db   = "feet_shop_db"; // Nama database yang tadi dibuat

// Melakukan koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek jika koneksi gagal
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>
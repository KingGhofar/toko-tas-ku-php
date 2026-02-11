<?php
// koneksi database
$host = "localhost";      // Nama host (default: localhost)
$user = "root";           // Username database (default: root)
$password = "";           // Password database (kosong untuk XAMPP/MAMP)
$database = "TokoTasKu";   // Nama database yang digunakan

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>

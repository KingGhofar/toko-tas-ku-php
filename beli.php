<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $produk_id = $_GET['id'];
    $jumlah = 1; 

    $query = "SELECT * FROM keranjang WHERE user_id = '$user_id' AND produk_id = '$produk_id'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $query_update = "UPDATE keranjang SET jumlah = jumlah + 1 WHERE user_id = '$user_id' AND produk_id = '$produk_id'";
        mysqli_query($koneksi, $query_update);
    } else {
        $query_insert = "INSERT INTO keranjang (user_id, produk_id, jumlah) VALUES ('$user_id', '$produk_id', '$jumlah')";
        mysqli_query($koneksi, $query_insert);
    }

    header("Location: keranjang.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>

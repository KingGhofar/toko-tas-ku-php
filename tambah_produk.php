<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp_name, "images/" . $gambar);

    $query = "INSERT INTO produk (nama, deskripsi, harga, stok, gambar) VALUES ('$nama', '', $harga, $stok, '$gambar')";
    mysqli_query($koneksi, $query);

    header("Location: admin.php");
    exit();
}
?>

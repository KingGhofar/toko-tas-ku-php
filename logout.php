<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];

$query_hapus_keranjang = "DELETE FROM keranjang WHERE user_id = '$user_id'";
mysqli_query($koneksi, $query_hapus_keranjang);

$_SESSION['message'] = "Anda telah berhasil logout.";

session_unset();  
session_destroy();  

header("Location: index.php");  
exit();
?>

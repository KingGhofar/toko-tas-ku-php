<?php
session_start();

if (empty($_SESSION['keranjang'])) {
    header("Location: index.php");
    exit();
}

unset($_SESSION['keranjang']); 

header("Location: index.php"); 
exit();


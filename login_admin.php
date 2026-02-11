<?php
include 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' AND role = 'admin'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['role'] = 'admin';
        header("Location: admin.php");
    } else {
        echo "<script>alert('Username atau password salah!'); window.location.href='index.php';</script>";
    }
}
?>

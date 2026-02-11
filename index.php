<?php
include 'koneksi.php';
session_start();

$query = "SELECT * FROM produk";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop - Toko Tas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: #333;
        }

        .navbar-brand {
            color: #fff;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            color: #fff;
        }

        .navbar-nav .nav-link:hover {
            color: #f0ad4e;
        }

        .jumbotron {
            background-color: #007bff;
            color: #fff;
            border-radius: 10px;
            margin-bottom: 0;
            padding: 50px;
        }

        .jumbotron h1 {
            font-size: 3rem;
            font-weight: 600;
        }

        .jumbotron p {
            font-size: 1.25rem;
            font-weight: 300;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card img {
            border-radius: 15px 15px 0 0;
            object-fit: cover;
            height: 200px;
        }

        .card-body {
            padding: 20px;
        }

        .card-body h5 {
            font-size: 1.2rem;
            font-weight: 500;
        }

        .card-body p {
            font-size: 1rem;
            font-weight: 300;
            color: #888;
        }

        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 30px;
        }

        .btn-primary:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .modal-content {
            border-radius: 10px;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }

        .modal-body input {
            border-radius: 20px;
        }

        .navbar-toggler-icon {
            background-color: #f0ad4e;
        }

        @media (max-width: 768px) {
            .navbar-nav {
                text-align: center;
            }

            .card-body h5 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">Toko Tas</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="keranjang.php">Keranjang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>
            <li class="nav-item">
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#loginModal">Login Admin</button>
            </li>
        </ul>
    </div>
</nav>

<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="login_admin.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login Admin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="jumbotron text-center">
    <h1 class="display-4">Selamat Datang di Toko Tas</h1>
    <p class="lead">Temukan koleksi tas terbaik untuk kebutuhan Anda.</p>
</div>

<div class="container">
    <div class="row">
        <?php while ($produk = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-3 mb-4">
            <div class="card">
                <img src="<?= $produk['gambar']; ?>" class="card-img-top" alt="<?= $produk['nama']; ?>" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?= $produk['nama']; ?></h5>
                    <p class="card-text">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></p>
                    <a href="beli.php?id=<?= $produk['id']; ?>" class="btn btn-primary">Beli</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

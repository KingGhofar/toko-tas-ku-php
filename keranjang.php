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
}

$query_keranjang = "SELECT p.nama, p.harga, k.jumlah, p.id FROM keranjang k JOIN produk p ON k.produk_id = p.id WHERE k.user_id = '$user_id'";
$result_keranjang = mysqli_query($koneksi, $query_keranjang);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        h3 {
            font-size: 28px;
            color: #343a40;
            margin-bottom: 20px;
        }

        .container {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table.table th, table.table td {
            text-align: center;
            vertical-align: middle;
        }

        table.table {
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        table.table th {
            background-color: #007bff;
            color: white;
        }

        table.table td {
            background-color: #f9f9f9;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
            color: #007bff;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .empty-message {
            font-size: 20px;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h3>Keranjang Belanja</h3>

        <?php if (mysqli_num_rows($result_keranjang) == 0) { ?>
            <p class="empty-message">Keranjang Anda kosong.</p>
        <?php } else { ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    while ($keranjang = mysqli_fetch_assoc($result_keranjang)) {
                        $produk_id = $keranjang['id'];
                        $jumlah = $keranjang['jumlah'];
                        $total_harga = $keranjang['harga'] * $jumlah;
                        $total += $total_harga;
                    ?>
                    <tr>
                        <td><?= $keranjang['nama']; ?></td>
                        <td>Rp <?= number_format($keranjang['harga'], 0, ',', '.'); ?></td>
                        <td><?= $jumlah; ?></td>
                        <td>Rp <?= number_format($total_harga, 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="total">
                <p>Total: Rp <?= number_format($total, 0, ',', '.'); ?></p>
            </div>
            <a href="pembayaran.php" class="btn btn-success">Proses Pembayaran</a>
        <?php } ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

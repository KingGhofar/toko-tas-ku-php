<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 

$query_keranjang = "SELECT p.nama, p.harga, k.jumlah, p.id FROM keranjang k JOIN produk p ON k.produk_id = p.id WHERE k.user_id = '$user_id'";
$result_keranjang = mysqli_query($koneksi, $query_keranjang);

if (mysqli_num_rows($result_keranjang) == 0) {
    header("Location: index.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h3>Rincian Pembayaran</h3>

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
        
        <h4>Total: Rp <?= number_format($total, 0, ',', '.'); ?></h4>

        <form action="proses_pembayaran.php" method="POST">
            <div class="form-group">
                <label for="alamat">Alamat Pengiriman</label>
                <input type="text" class="form-control" id="alamat" name="alamat" required>
            </div>
            <button type="submit" class="btn btn-success">Bayar</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

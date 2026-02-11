<div class="container mt-5">
    <div class="row">
        <?php
        // Ambil data produk dari database
        include 'koneksi.php'; 
        $query = mysqli_query($koneksi, "SELECT * FROM produk");
        while ($produk = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-3">
            <div class="card mb-4">
                <img src="images/<?= $produk['gambar']; ?>" class="card-img-top" alt="<?= $produk['nama']; ?>">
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

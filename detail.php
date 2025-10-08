<?php 
session_start();
include 'koneksi.php';

// Mendapatkan id_produk dari URL
$id_produk = $_GET["id"];

// Query untuk mengambil data detail produk
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk = '$id_produk'");
$detail = $ambil->fetch_assoc();

// Query untuk menghitung rata-rata rating
$ambilRating = $koneksi->query("SELECT AVG(rating) AS rata_rating, COUNT(*) AS total_ulasan 
    FROM ulasan WHERE id_produk = '$id_produk'");
$dataRating = $ambilRating->fetch_assoc();
$rataRating = round($dataRating['rata_rating'], 1);
$totalUlasan = $dataRating['total_ulasan'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail</title>
    <!-- Meta tags dan CSS -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        /* Media Query untuk layar kecil */
@media (max-width: 576px) {
    /* Atur ulang gambar produk */
    .kontent img {
        width: 100%;
        height: auto;
    }

    /* Tombol beli dan input jumlah */
    .kontent .form-group {
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    .kontent .form-control {
        margin-bottom: 10px;
    }

    .kontent .btn-success {
        width: 100%;
    }

    /* Atur margin dan padding untuk elemen teks */
    .kontent h2, .kontent h4, .kontent h5, .kontent p {
        text-align: center;
    }

    /* Kartu ulasan */
    .card {
        margin-bottom: 15px;
    }
}
    </style>
</head>
<body>

<?php include 'template/navbar.php'; ?>

<section class="kontent" style="margin-top:10%;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img src="./admin/foto_produk/<?= $detail['foto_produk']; ?>" class="img-responsive" width="500">
            </div>
            <div class="col-md-6">
                <h2><?= $detail["nama_produk"]; ?></h2>
                <h4>Rp. <?= number_format($detail["harga"]); ?></h4>
                <h5>Stok: <?= $detail["stok_produk"]; ?></h5>

                <!-- Tampilkan Rating -->
                <p>
                    <?php if ($rataRating > 0): ?>
                        <?= str_repeat("⭐", floor($rataRating)); ?>
                        <?= $rataRating; ?> / 5 (<?= $totalUlasan; ?> ulasan)
                    <?php else: ?>
                        <span class="text-muted">Belum ada rating</span>
                    <?php endif; ?>
                </p>

                <form method="post">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="number" min="1" class="form-control" name="jumlah" max="<?= $detail["stok_produk"]; ?>">
                            <div class="input-group-btn">
                                <button class="btn btn-success" name="beli">Beli Sekarang</button>
                            </div>
                        </div>
                    </div>      
                </form>

                <?php 
                    if (isset($_POST["beli"])) {
                        if($detail["stok_produk"] > 0) {
                            $jumlah = $_POST["jumlah"];
                            $_SESSION["keranjang"][$id_produk]= $jumlah;

                            echo "<script>alert('Produk telah ditambahkan ke keranjang belanja');</script>";
                            echo "<script>location='keranjang.php';</script>";
                        } else {
                            echo "<script>alert('Stok Produk Kosong');</script>";
                            echo "<script>location='index.php';</script>";
                        }
                    }
                ?>

                <h4>Deskripsi Produk</h4>
                <p><?= $detail["deskripsi"]; ?></p>
            </div>
        </div>

		<br>

        <!-- Tampilkan Ulasan -->
        <?php 
        $ambilUlasan = $koneksi->query("SELECT * FROM ulasan 
            JOIN pelanggan ON ulasan.id_pelanggan = pelanggan.id_pelanggan 
            WHERE ulasan.id_produk='$id_produk' ORDER BY ulasan.tanggal_ulasan DESC");

        if ($ambilUlasan->num_rows > 0): ?>
            <?php while($ulasan = $ambilUlasan->fetch_assoc()): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?= $ulasan['nama_pelanggan']; ?> <small class="text-muted">(<?= $ulasan['tanggal_ulasan']; ?>)</small></h5>
                        <p class="card-text">
                            <?= str_repeat("⭐", $ulasan['rating']); ?> (<?= $ulasan['rating']; ?>)
                        </p>
                        <p class="card-text"><?= $ulasan['komentar']; ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
        <?php endif; ?>

        <?php if (isset($_SESSION["pelanggan"])): ?>
            <a href="tambah_ulasan.php?id=<?= $id_produk; ?>" class="btn btn-primary">Beri Ulasan</a>
        <?php endif; ?>

    </div>
</section>
<br>
<?php include 'template/footer.php'; ?>
</body>
</html>

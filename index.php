<?php 
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Tokopedia</title>

    <style>
        @media (max-width: 576px) {
            .col-6 {
                flex: 0 0 33.33%;
                max-width: 33.33%;
            }
        }
    </style>
</head>
<body>

<?php include 'template/navbar.php'; ?>

<div class="row mt-5 ml-2 no-gutters">
    <div class="col-md-2 bg-light">
        <ul class="list-group list-group-flush p-2 pt-5">
            <li class="list-group-item bg-success text-white"><i class="fas fa-list"></i> KATEGORI PRODUK</li>

            <?php $ambil = $koneksi->query("SELECT * FROM kategori"); ?>
            <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                <li class="list-group-item bg-secondary text-white">
                    <i class="fas fa-angle-double-right"></i>
                    <a href="kategori.php?category=<?php echo $pecah['id_kategori']; ?>" class="text-white"><?php echo $pecah["kategori"]; ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>

    <div class="col-md-10 mt-4">
        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/5.png" class="d-block w-100 img-fluid" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="img/2.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="img/3.png" class="d-block w-100" alt="...">
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>

        <h4 class="text-center font-weight-bold m-4" style="color: black;">PRODUK TERBARU</h4>
        
        <div class="row">
            <?php 
            $ambil = $koneksi->query("SELECT produk.*, 
                IFNULL(AVG(ulasan.rating), 0) AS rata_rating, 
                COUNT(ulasan.rating) AS total_ulasan 
                FROM produk 
                LEFT JOIN ulasan ON produk.id_produk = ulasan.id_produk 
                GROUP BY produk.id_produk 
                ORDER BY produk.id_produk DESC LIMIT 0,4");

            while ($perproduk = $ambil->fetch_assoc()) { 
            ?>
                <!-- Grid Responsif -->
                <div class="col-6 col-sm-4 col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <img src="./admin/foto_produk/<?= $perproduk['foto_produk']; ?>" alt="Gambar Produk" style="width:100%; height:auto;">
                        <div class="card-body">
                            <h3><?= $perproduk['nama_produk']; ?></h3>
                            <h5>Rp. <?= number_format($perproduk['harga']); ?></h5>

                            <!-- Tampilkan Rating -->
                            <p>
                                <?= str_repeat("⭐", floor($perproduk['rata_rating'])); ?>
                                <span>(<?= number_format($perproduk['rata_rating'], 1); ?>)</span>
                                <small class="text-muted">(<?= $perproduk['total_ulasan']; ?> ulasan)</small>
                            </p>

                            <a href="beli.php?id=<?= $perproduk['id_produk']; ?>" class="btn btn-success">Beli</a>
                            <a href="detail.php?id=<?= $perproduk['id_produk']; ?>" class="btn btn-light">Detail</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>

<!-- Optional JavaScript -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>

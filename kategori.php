<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tokopedia</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php include 'template/navbar.php'; ?>

    <div class="container mt-5">
        <div class="row">
            <!-- Sidebar Kategori -->
            <div class="col-md-3">
                <ul class="list-group">
                    <li class="list-group-item bg-success text-white"><i class="fas fa-list"></i> KATEGORI PRODUK</li>
                    <?php
                    // Ambil data kategori
                    $ambilKategori = $koneksi->query("SELECT * FROM kategori");
                    while ($kategori = $ambilKategori->fetch_assoc()) {
                    ?>
                    <li class="list-group-item">
                        <a href="kategori.php?category=<?php echo $kategori['id_kategori']; ?>" class="text-dark">
                            <i class="fas fa-angle-double-right"></i> <?php echo $kategori['kategori']; ?>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>

            <!-- Konten Produk -->
            <div class="col-md-9">
                <h3 class="text-center my-4 text-dark">KATEGORI PRODUK</h3>
                <div class="row">
                    <?php
                    // Validasi parameter dan ambil data produk berdasarkan kategori
                    $category = isset($_GET['category']) ? intval($_GET['category']) : 0;
                    if ($category > 0) {
                        $ambilProduk = $koneksi->query("SELECT * FROM produk WHERE id_kategori = '$category'");
                        if ($ambilProduk->num_rows > 0) {
                            while ($produk = $ambilProduk->fetch_assoc()) {
                    ?>
                    <div class="col-md-4 col-6 mb-4">
                        <div class="card h-100">
                            <img src="./admin/foto_produk/<?php echo $produk['foto_produk']; ?>" class="card-img-top" alt="<?php echo $produk['nama_produk']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $produk['nama_produk']; ?></h5>
                                <p class="card-text">Rp. <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="card-footer text-center">
                                <a href="beli.php?id=<?php echo $produk['id_produk']; ?>" class="btn btn-primary btn-sm">Beli</a>
                                <a href="detail.php?id=<?php echo $produk['id_produk']; ?>" class="btn btn-secondary btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                    <?php
                            }
                        } else {
                            echo '<div class="col-12"><div class="alert alert-warning text-center">Tidak ada produk untuk kategori ini.</div></div>';
                        }
                    } else {
                        echo '<div class="col-12"><div class="alert alert-warning text-center">Kategori tidak valid atau belum dipilih.</div></div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'template/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>

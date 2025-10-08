<?php include 'koneksi.php'; ?>

<?php 
$keyword = $_GET["keyword"];

$semuadata = array();
$ambil = $koneksi->query("SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%'");
while($pecah = $ambil->fetch_assoc()) {
    $semuadata[] = $pecah;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pencarian</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="style.css"> 
</head>
<body>

    <!-- Navbar -->
    <?php include 'template/navbar.php'; ?>

    <!-- Konten Utama -->
    <div class="container mt-5">
        <h4 class="text-center font-weight-bold mb-4">Pencarian Produk: <span class="text-danger"><?php echo $keyword; ?></span></h4>
        <div class="row">
            <!-- Sidebar Kategori -->
            <div class="col-md-3 mb-4">
                <ul class="list-group">
                    <li class="list-group-item bg-success text-white"><i class="fas fa-list"></i> KATEGORI PRODUK</li>
                    <?php
                    $ambilKategori = $koneksi->query("SELECT * FROM kategori");
                    while($kategori = $ambilKategori->fetch_assoc()) {
                        echo '<li class="list-group-item"><a href="kategori.php?category=' . $kategori['id_kategori'] . '"><i class="fas fa-angle-double-right"></i> ' . $kategori['kategori'] . '</a></li>';
                    }
                    ?>
                </ul>
            </div>
            <!-- Produk -->
            <div class="col-md-9">
                <?php if(empty($semuadata)) { ?>
                    <div class="alert alert-danger text-center">Produk dengan kata kunci "<strong><?php echo $keyword; ?></strong>" tidak ditemukan.</div>
                <?php } else { ?>
                    <div class="row">
                        <?php foreach ($semuadata as $key => $value): ?>
                            <div class="col-md-4 col-6 mb-4">
                                <div class="card h-100">
                                    <img src="admin/foto_produk/<?php echo $value['foto_produk']; ?>" class="card-img-top" alt="<?php echo $value['nama_produk']; ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $value['nama_produk']; ?></h5>
                                        <p class="card-text">Rp <?php echo number_format($value['harga']); ?></p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <a href="beli.php?id=<?php echo $value['id_produk']; ?>" class="btn btn-success btn-sm">Beli</a>
                                        <a href="detail.php?id=<?php echo $value['id_produk']; ?>" class="btn btn-light btn-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'template/footer.php'; ?>

    <!-- Optional JavaScript -->
    <!-- jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
session_start();
include 'koneksi.php';

if (empty($_SESSION["keranjang"]) or !isset($_SESSION["keranjang"])) {
  echo "<script>alert('Keranjang Kosong, Silahkan belanja dulu');</script>";
  echo "<script>location='index.php';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Keranjang Belanja</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="style.css">
  <style>
    .table th, .table td { vertical-align: middle; text-align: center; }
    .btn-xs { font-size: 0.8rem; padding: 0.25rem 0.5rem; }
    @media (max-width: 768px) { .konten { margin-top: 15%; } }

    /* Media Query untuk layar kecil */
    @media (max-width: 576px) {
    /* Ukuran tombol untuk layar kecil */
    .btn {
        font-size: 0.75rem; /* Diperkecil */
        padding: 0.3rem 0.5rem; /* Diperkecil */
    }

    .btn-info, .btn-success {
        width: auto; /* Agar tidak terlalu besar */
        font-size: 0.8rem;
        padding: 0.35rem 0.6rem;
    }

    .btn-danger {
        font-size: 0.7rem;
        padding: 0.25rem 0.4rem;
    }
}

  </style>
</head>
<body>

<?php include 'template/navbar.php'; ?>

<section class="konten" style="margin-top: 10%;">
  <div class="container">
    <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
    <hr>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="thead-light">
          <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>SubHarga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $nomor = 1; 
          $totalKeranjang = count($_SESSION["keranjang"]);
          if ($totalKeranjang > 0):
            foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): 
              $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
              $pecah = $ambil->fetch_assoc();

              if (!$pecah) continue; // Skip jika produk tidak ditemukan

              $subharga = (float)$pecah["harga"] * (int)$jumlah;
          ?>
            <tr>
              <td><?php echo $nomor++; ?></td>
              <td><?php echo htmlspecialchars($pecah['nama_produk']); ?></td>
              <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
              <td><?php echo $jumlah; ?></td>
              <td>Rp. <?php echo number_format($subharga); ?></td>
              <td>
                <a href="hapuskeranjang.php?id=<?php echo $id_produk ?>" class="btn btn-danger btn-xs">DELETE</a>
              </td>
            </tr>
          <?php endforeach; 
          else: ?>
            <tr><td colspan="6">Keranjang kosong. Silakan belanja terlebih dahulu.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-4 d-flex justify-content-between">
      <a href="index.php" class="btn btn-info"><i class="fas fa-plus"></i> Tambah Belanja</a>
      <a href="checkout.php" class="btn btn-success"><i class="fas fa-shopping-cart"></i> Checkout</a>
    </div>
  </div>
</section>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>

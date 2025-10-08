<?php 
session_start();
include 'koneksi.php';

// Jika tidak ada session pelanggan (belum login), arahkan ke login.php
if (!isset($_SESSION["pelanggan"])) {
  echo "<script>alert('Silahkan login dulu');</script>";
  echo "<script>location='login.php';</script>";
  exit;
}

// Jika keranjang kosong, arahkan ke halaman utama
if (empty($_SESSION["keranjang"]) || !isset($_SESSION["keranjang"])) {
  echo "<script>alert('Silahkan belanja dulu');</script>";
  echo "<script>location='index.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .konten {
      margin-top: 7%;
      margin-bottom: 5%;
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }
    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }
    textarea {
      resize: none;
    }
    footer {
      background-color: #343a40;
      color: white;
      padding: 20px 0;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <?php include 'template/navbar.php'; ?>

  <!-- Konten -->
  <section class="konten">
    <div class="container">
      <div class="text-center mb-4">
        <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
        <p class="text-muted">Berikut adalah detail belanjaan Anda</p>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="thead-dark">
            <tr>
              <th>No</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php $nomor = 1; ?>
            <?php $totalbelanja = 0; ?>
            <?php foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): ?>
              <?php 
                $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                $pecah = $ambil->fetch_assoc();
                $subharga = $pecah["harga"] * $jumlah;
              ?>
              <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo htmlspecialchars($pecah['nama_produk']); ?></td>
                <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp. <?php echo number_format($subharga); ?></td>
              </tr>
              <?php $nomor++; ?>
              <?php $totalbelanja += $subharga; ?>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" class="text-right">Total Belanja</th>
              <th>Rp. <?php echo number_format($totalbelanja); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>

      <form method="post">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label>Nama Pelanggan</label>
              <input type="text" readonly value="<?php echo htmlspecialchars($_SESSION["pelanggan"]['nama_pelanggan']); ?>" class="form-control">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Telepon</label>
              <input type="text" readonly value="<?php echo htmlspecialchars($_SESSION["pelanggan"]['telepon']); ?>" class="form-control">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Ongkos Kirim</label>
              <select class="form-control" name="id_ongkir" required>
                <option value="">Pilih ongkos kirim</option>
                <?php 
                  $ambil = $koneksi->query("SELECT * FROM ongkir");
                  while ($perongkir = $ambil->fetch_assoc()): 
                ?>
                  <option value="<?php echo $perongkir["id_ongkir"]; ?>">
                    <?php echo htmlspecialchars($perongkir['nama_kota']); ?> - Rp. <?php echo number_format($perongkir['tarif']); ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Alamat Lengkap Pengiriman</label>
          <textarea class="form-control" name="alamat_pengiriman" rows="3" placeholder="Masukkan alamat lengkap pengiriman" required></textarea>
        </div>
        <button class="btn btn-success btn-block" name="checkout">Checkout</button>
      </form>

      <?php 
      if (isset($_POST["checkout"])) {
        $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];
        $id_ongkir = $_POST["id_ongkir"];
        $tanggal_pembelian = date("Y-m-d");
        $alamat = $_POST["alamat_pengiriman"];

        $ambil = $koneksi->query("SELECT * FROM ongkir WHERE id_ongkir='$id_ongkir'");
        $arrayongkir = $ambil->fetch_assoc();
        $nama_kota = $arrayongkir['nama_kota'];
        $tarif = $arrayongkir['tarif'];

        $total_pembelian = $totalbelanja + $tarif;

        // Simpan data pembelian
        $koneksi->query("INSERT INTO pembelian (id_pelanggan, id_ongkir, tgl_pembelian, total_pembelian, nama_kota, tarif, alamat_pengiriman)
                         VALUES ('$id_pelanggan', '$id_ongkir', '$tanggal_pembelian', '$total_pembelian', '$nama_kota', '$tarif', '$alamat')");

        $id_pembelian_barusan = $koneksi->insert_id;

        foreach ($_SESSION["keranjang"] as $id_produk => $jumlah) {
          $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
          $perproduk = $ambil->fetch_assoc();

          $nama = $perproduk['nama_produk'];
          $harga = $perproduk['harga'];
          $berat = $perproduk['berat'];

          $subberat = $perproduk['berat'] * $jumlah;
          $subharga = $perproduk['harga'] * $jumlah;

          $koneksi->query("INSERT INTO pembelian_produk (id_pembelian, id_produk, nama, harga, berat, subberat, subharga, jumlah)
                           VALUES ('$id_pembelian_barusan', '$id_produk', '$nama', '$harga', '$berat', '$subberat', '$subharga', '$jumlah')");

          // Update stok produk
          $koneksi->query("UPDATE produk SET stok_produk = stok_produk - $jumlah WHERE id_produk='$id_produk'");
        }

        unset($_SESSION['keranjang']);

        echo "<script>alert('Pembelian sukses!');</script>";
        echo "<script>location='nota.php?id=$id_pembelian_barusan';</script>";
      }
      ?>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'template/footer.php'; ?>

</body>
</html>
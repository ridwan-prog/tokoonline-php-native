<?php 
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nota Pembelian</title>
  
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
    .nota-section {
      margin-top: 7%;
      margin-bottom: 5%;
    }
    .nota-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .nota-header h2 {
      color: #007bff;
      font-weight: bold;
    }
    .nota-header p {
      color: #6c757d;
    }
    .table th {
      background-color: #007bff;
      color: white;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .alert-info {
      background-color: #e9f7fd;
      color: #007bff;
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }
    .btn-success:hover {
      background-color: #218838;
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

  <!-- Nota Section -->
  <section class="nota-section">
    <div class="container">
      <div class="nota-header">
        <h2><i class="fas fa-receipt"></i> Nota Pembelian</h2>
        <p>Detail pembelian Anda</p>
      </div>

      <?php 
      $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]'");
      $detail = $ambil->fetch_assoc();

      // Validasi akses pelanggan
      $idpelangganyangbeli = $detail["id_pelanggan"];
      $idpelangganyanglogin = $_SESSION["pelanggan"]["id_pelanggan"];
      if ($idpelangganyangbeli !== $idpelangganyanglogin) {
        echo "<script>alert('Jangan nakal!');</script>";
        echo "<script>location='riwayat.php';</script>";
        exit();
      }
      ?>

      <!-- Informasi Pembelian -->
      <div class="row">
        <div class="col-md-4">
          <h5><i class="fas fa-user"></i> Pelanggan</h5>
          <p>
            <strong><?php echo htmlspecialchars($detail['nama_pelanggan']); ?></strong><br>
            <?php echo htmlspecialchars($detail['telepon']); ?><br>
            <?php echo htmlspecialchars($detail['email']); ?>
          </p>
        </div>
        <div class="col-md-4">
          <h5><i class="fas fa-shopping-cart"></i> Pembelian</h5>
          <p>
            <strong>No. Pembelian:</strong> <?php echo $detail['id_pembelian']; ?><br>
            <strong>Tanggal:</strong> <?php echo $detail['tgl_pembelian']; ?><br>
            <strong>Total:</strong> Rp. <?php echo number_format($detail['total_pembelian']); ?>
          </p>
        </div>
        <div class="col-md-4">
          <h5><i class="fas fa-truck"></i> Pengiriman</h5>
          <p>
            <strong>Kota:</strong> <?php echo htmlspecialchars($detail['nama_kota']); ?><br>
            <strong>Ongkos Kirim:</strong> Rp. <?php echo number_format($detail['tarif']); ?><br>
            <strong>Alamat:</strong> <?php echo htmlspecialchars($detail['alamat_pengiriman']); ?>
          </p>
        </div>
      </div>

      <!-- Tabel Produk -->
      <div class="table-responsive mt-4">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Berat (Gr)</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php $nomor = 1; ?>
            <?php 
            $ambil = $koneksi->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'");
            while ($pecah = $ambil->fetch_assoc()): 
            ?>
              <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo htmlspecialchars($pecah['nama']); ?></td>
                <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
                <td><?php echo $pecah['berat']; ?></td>
                <td><?php echo $pecah['jumlah']; ?></td>
                <td>Rp. <?php echo number_format($pecah['subharga']); ?></td>
              </tr>
              <?php $nomor++; ?>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Informasi Pembayaran -->
      <div class="alert alert-info mt-4">
        <p>
          Silahkan melakukan pembayaran sebesar <strong>Rp. <?php echo number_format($detail['total_pembelian']); ?></strong> ke rekening berikut:<br>
          <strong>Dana:</strong> 08568003904 a.n. Muhammad Ridwan<br>
          <strong>Bank BRI:</strong> 5635010400065 a.n. Muhammad Ridwan
        </p>
      </div>

      <!-- Tombol Download Nota -->
      <div class="text-right">
        <a href="download_nota.php?id=<?php echo $_GET['id']; ?>" class="btn btn-success"><i class="fas fa-download"></i> Download Nota</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'template/footer.php'; ?>

</body>
</html>
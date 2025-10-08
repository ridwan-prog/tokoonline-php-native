<?php 
session_start();
include 'koneksi.php';

// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"])) {
  echo "<script>alert('Silahkan login dulu');</script>";
  echo "<script>location='login.php';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Belanja</title>
  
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
    .riwayat {
      margin-top: 7%;
      margin-bottom: 5%;
    }
    .riwayat-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .riwayat-header h3 {
      font-weight: bold;
      color: #007bff;
    }
    .table th {
      background-color: #007bff;
      color: white;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .btn-info {
      background-color: #17a2b8;
      border-color: #17a2b8;
    }
    .btn-info:hover {
      background-color: #138496;
      border-color: #117a8b;
    }
    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }
    .btn-warning:hover {
      background-color: #e0a800;
      border-color: #d39e00;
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

  <!-- Riwayat Belanja -->
  <section class="riwayat">
    <div class="container">
      <div class="riwayat-header">
        <h3><i class="fas fa-history"></i> Riwayat Belanja Anda</h3>
        <p class="text-muted">Halo, <strong><?php echo $_SESSION["pelanggan"]["nama_pelanggan"]; ?></strong>. Berikut adalah riwayat belanja Anda.</p>
      </div>

      <!-- Tabel Riwayat -->
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No.</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Total</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $nomor = 1;
            $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];
            $ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pelanggan='$id_pelanggan' ORDER BY id_pembelian DESC");
            while ($pecah = $ambil->fetch_assoc()): 
            ?>
              <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo $pecah["tgl_pembelian"]; ?></td>
                <td>
                  <?php echo $pecah["status_pembelian"]; ?><br>
                  <?php if (!empty($pecah['resi_pengiriman'])): ?>
                    <small class="text-muted">Resi: <?php echo $pecah['resi_pengiriman']; ?></small>
                  <?php endif; ?>
                </td>
                <td>Rp. <?php echo number_format($pecah["total_pembelian"]); ?></td>
                <td>
                  <a href="nota.php?id=<?php echo $pecah["id_pembelian"]; ?>" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Nota</a>
                  <?php if ($pecah['status_pembelian'] == "pending"): ?>
                    <a href="pembayaran.php?id=<?php echo $pecah["id_pembelian"]; ?>" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i> Konfirmasi</a>
                  <?php else: ?>
                    <a href="lihat_pembayaran.php?id=<?php echo $pecah["id_pembelian"]; ?>" class="btn btn-warning btn-sm"><i class="fas fa-eye"></i> Lihat Pembayaran</a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php $nomor++; ?>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'template/footer.php'; ?>

</body>
</html>
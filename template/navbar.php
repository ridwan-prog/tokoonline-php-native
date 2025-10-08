<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <title>Navbar Responsive</title>
  <style>
    .navbar {
      background-color: #008000; /* Warna hijau */
    }
    .navbar-brand h2 {
      font-family: 'Monotype Corsiva', cursive;
      font-size: 1.8rem;
      font-weight: bold;
      color: white;
      margin: 0;
    }
    .nav-link {
      color: white !important;
      font-weight: bold;
    }
    .nav-link:hover {
      color: #cce7cc !important; /* Efek hover */
    }
    .form-control {
      border-radius: 20px;
    }
    .btn-success {
      border-radius: 20px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand" href="#">
        <h2>Tokopedia</h2>
      </a>

      <!-- Toggler (Hamburger Menu) -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="keranjang.php">Keranjang</a>
          </li>

          <!-- Jika sudah login -->
          <?php if (isset($_SESSION["pelanggan"])): ?>
          <li class="nav-item">
            <a class="nav-link" href="riwayat.php">Riwayat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
          <?php else: ?>
          <!-- Jika belum login -->
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="daftar.php">Daftar</a>
          </li>
          <?php endif; ?>

          <!-- Chat Admin -->
          <li class="nav-item">
            <a class="nav-link" href="chat_user.php"><i class="fa fa-comments"></i> Chat Admin</a>
          </li>
        </ul>

        <!-- Form Pencarian -->
        <form class="form-inline ml-lg-3 mt-2 mt-lg-0" action="pencarian.php" method="get">
          <input class="form-control mr-sm-2" type="text" name="keyword" placeholder="Cari" aria-label="Cari">
          <button class="btn btn-success my-2 my-sm-0" type="submit">Cari</button>
        </form>
      </div>
    </div>
  </nav>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
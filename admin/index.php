<?php 
session_start();
$koneksi = new mysqli("localhost", "root", "", "tokoribj");

if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login');</script>";
    echo "<script>location='login.php'</script>";
    header('location:login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Tokopedia</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background-color: #343a40;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            padding-top: 1rem;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
            text-decoration: none;
        }
        .sidebar .nav-item .nav-link {
            padding: 0.75rem 1rem;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .content {
            margin-left: 250px;
            padding: 2rem;
        }
        .user-image {
            width: 100px;
            height: auto;
            border-radius: 50%;
            margin: 1rem auto;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <div class="text-center">
            <img src="assets/img/logo.png" alt="Logo" class="user-image">
            <h5>Admin Tokopedia</h5>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="index.php" class="nav-link"><i class="fa fa-home me-2"></i> Home</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=pelanggan" class="nav-link"><i class="fa fa-users me-2"></i> Data Pelanggan</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=kategori" class="nav-link"><i class="fa fa-list-alt me-2"></i> Data Kategori</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=produk" class="nav-link"><i class="fa fa-cube me-2"></i> Data Produk</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=ongkir" class="nav-link"><i class="fa fa-truck me-2"></i> Data Ongkir</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=pembelian" class="nav-link"><i class="fa fa-shopping-cart me-2"></i> Data Pembelian</a>
            </li>
            <li class="nav-item">
                <a href="index.php?page=laporan" class="nav-link"><i class="fa fa-print me-2"></i> Cetak Laporan</a>
            </li>
            <li class="nav-item">
                <!-- Link ke halaman chat_admin.php -->
                <a href="chat_admin.php" class="nav-link"><i class="fa fa-comments me-2"></i> Chat dengan user</a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
            <div class="container-fluid">
                <span class="navbar-brand">Dashboard Admin</span>
                <div class="d-flex">
                    <span class="me-3"><?php echo date('d-M-Y'); ?></span>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </nav>
        
        <!-- Content Area -->
        <div class="card">
            <div class="card-body">
                <?php 
                $page = @$_GET['page'];
                $aksi = @$_GET['aksi'];

                if ($page == "produk") {
                    if ($aksi == "") {
                        include "page/produk/produk.php";
                    } elseif ($aksi == "tambah") {
                        include "page/produk/tambah.php";
                    } elseif ($aksi == "hapus") {
                        include "page/produk/hapus.php";
                    } elseif ($aksi == "ubah") {
                        include "page/produk/ubah.php";
                    }
                } elseif ($page == "pelanggan") {
                    if ($aksi == "") {
                        include "page/pelanggan/pelanggan.php";
                    } elseif ($aksi == "hapus") {
                        include "page/pelanggan/hapus.php";
                    }
                } elseif ($page == "pembelian") {
                    if ($aksi == "") {
                        include "page/pembelian/pembelian.php";
                    } elseif ($aksi == "detail") {
                        include "page/pembelian/detail.php";
                    } elseif ($aksi == "pembayaran") {
                        include "page/pembelian/pembayaran.php";
                    }
                } elseif ($page == "laporan") {
                    if ($aksi == "") {
                        include "page/laporan/halamanlaporan.php";
                    } elseif ($aksi == "cetak") {
                        include "page/laporan/cetak.php";
                    }
                } elseif ($page == "ongkir") {
                    if ($aksi == "") {
                        include "page/ongkir/ongkir.php";
                    } elseif ($aksi == "tambah") {
                        include "page/ongkir/tambah.php";
                    } elseif ($aksi == "ubah") {
                        include "page/ongkir/ubah.php";
                    } elseif ($aksi == "hapus") {
                        include "page/ongkir/hapus.php";
                    }
                } elseif ($page == "kategori") {
                    if ($aksi == "") {
                        include "page/kategori/kategori.php";
                    } elseif ($aksi == "tambah") {
                        include "page/kategori/tambah.php";
                    } elseif ($aksi == "ubah") {
                        include "page/kategori/ubah.php";
                    } elseif ($aksi == "hapus") {
                        include "page/kategori/hapus.php";
                    }
                } else {
                    include 'home.php';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
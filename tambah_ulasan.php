<?php 
session_start();
include 'koneksi.php';

// Pastikan pelanggan login
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"])) {
    echo "<script>alert('Silahkan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Ambil ID Produk
$id_produk = $_GET['id'];

// Ambil ID Pelanggan
$id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

// Cek apakah pelanggan pernah membeli produk ini
$cekPembelian = $koneksi->query("SELECT * FROM pembelian_produk 
    JOIN pembelian ON pembelian_produk.id_pembelian = pembelian.id_pembelian
    WHERE pembelian.id_pelanggan = '$id_pelanggan' AND pembelian_produk.id_produk = '$id_produk'");

if ($cekPembelian->num_rows == 0) {
    echo "<script>alert('Anda belum pernah membeli produk ini!');</script>";
    echo "<script>location='detail.php?id=$id_produk';</script>";
    exit();
}

// Cek apakah pelanggan sudah memberikan ulasan untuk produk ini
$cekUlasan = $koneksi->query("SELECT * FROM ulasan 
    WHERE id_pelanggan = '$id_pelanggan' AND id_produk = '$id_produk'");

if ($cekUlasan->num_rows > 0) {
    echo "<script>alert('Anda sudah memberikan ulasan untuk produk ini!');</script>";
    echo "<script>location='detail.php?id=$id_produk';</script>";
    exit();
}

// Jika form dikirim
if ($_POST) {
    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];

    // Masukkan ulasan ke database
    $koneksi->query("INSERT INTO ulasan (id_produk, id_pelanggan, rating, komentar) VALUES ('$id_produk', '$id_pelanggan', '$rating', '$komentar')");

    echo "<script>alert('Terima kasih atas ulasan Anda!');</script>";
    echo "<script>location='detail.php?id=$id_produk';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ulasan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            max-width: 600px;
            background: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
        }
        h3 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #343a40;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-size: 1rem;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        textarea {
            resize: none;
        }
        @media (max-width: 576px) {
            h3 {
                font-size: 1.25rem;
            }
            .container {
                padding: 15px;
            }
            .btn-primary {
                font-size: 0.875rem;
                padding: 8px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Beri Ulasan</h3>
        <form method="post">
            <div class="form-group">
                <label for="rating">Rating (1-5)</label>
                <select name="rating" id="rating" class="form-control" required>
                    <option value="">Pilih Rating</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i; ?>"><?= $i; ?> Bintang</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="komentar">Komentar</label>
                <textarea name="komentar" id="komentar" class="form-control" rows="5" placeholder="Tulis komentar Anda..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Kirim Ulasan</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
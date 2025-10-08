<?php
session_start();

// Periksa apakah ada ID produk yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // Periksa apakah produk tersebut ada di keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        // Hapus produk dari keranjang
        unset($_SESSION['keranjang'][$id_produk]);

        // Tampilkan pesan berhasil
        echo "<script>alert('Produk berhasil dihapus dari keranjang');</script>";
    } else {
        // Jika produk tidak ditemukan di keranjang
        echo "<script>alert('Produk tidak ditemukan di keranjang');</script>";
    }
}

// Arahkan kembali ke halaman keranjang
echo "<script>location='keranjang.php';</script>";
?>
<?php
session_start();
require 'koneksi.php';
require_once('./tcpdf/fpdf.php'); // Load FPDF

// Ambil data pembelian berdasarkan ID
$ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan
    ON pembelian.id_pelanggan=pelanggan.id_pelanggan
    WHERE pembelian.id_pembelian='$_GET[id]'");
$detail = $ambil->fetch_assoc();

// Cek apakah pelanggan yang login adalah yang melakukan pembelian
$idpelangganyangbeli = $detail["id_pelanggan"];
$idpelangganyanglogin = $_SESSION["pelanggan"]["id_pelanggan"];

if ($idpelangganyangbeli !== $idpelangganyanglogin) {
    echo "<script>alert('Anda tidak berhak mengakses nota ini!');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// Ambil detail produk yang dibeli
$produk = $koneksi->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'");

// Inisialisasi FPDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Tambahkan judul
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Nota Pembelian', 0, 1, 'C');

// Tambahkan informasi pelanggan
$pdf->SetFont('Arial', '', 12);
$pdf->Ln(5);
$pdf->Cell(0, 10, 'Informasi Pelanggan:', 0, 1);
$pdf->Cell(50, 10, 'Nama:', 0, 0);
$pdf->Cell(100, 10, $detail['nama_pelanggan'], 0, 1);
$pdf->Cell(50, 10, 'Telepon:', 0, 0);
$pdf->Cell(100, 10, $detail['telepon'], 0, 1);
$pdf->Cell(50, 10, 'Email:', 0, 0);
$pdf->Cell(100, 10, $detail['email'], 0, 1);

$pdf->Ln(5);
$pdf->Cell(0, 10, 'Informasi Pembelian:', 0, 1);
$pdf->Cell(50, 10, 'No. Pembelian:', 0, 0);
$pdf->Cell(100, 10, $detail['id_pembelian'], 0, 1);
$pdf->Cell(50, 10, 'Tanggal:', 0, 0);
$pdf->Cell(100, 10, $detail['tgl_pembelian'], 0, 1);
$pdf->Cell(50, 10, 'Total Pembelian:', 0, 0);
$pdf->Cell(100, 10, 'Rp. ' . number_format($detail['total_pembelian']), 0, 1);
$pdf->Cell(50, 10, 'Alamat Pengiriman:', 0, 0);
$pdf->MultiCell(100, 10, $detail['alamat_pengiriman'], 0, 1);

// Tambahkan detail produk
$pdf->Ln(5);
$pdf->Cell(0, 10, 'Detail Produk:', 0, 1);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10, 10, 'No', 1, 0, 'C');
$pdf->Cell(70, 10, 'Nama Produk', 1, 0, 'C');
$pdf->Cell(30, 10, 'Harga', 1, 0, 'C');
$pdf->Cell(20, 10, 'Berat (Gr)', 1, 0, 'C');
$pdf->Cell(20, 10, 'Jumlah', 1, 0, 'C');
$pdf->Cell(30, 10, 'Subtotal', 1, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$nomor = 1;
while ($pecah = $produk->fetch_assoc()) {
    $pdf->Cell(10, 10, $nomor++, 1, 0, 'C');
    $pdf->Cell(70, 10, $pecah['nama'], 1, 0, 'L');
    $pdf->Cell(30, 10, 'Rp. ' . number_format($pecah['harga']), 1, 0, 'R');
    $pdf->Cell(20, 10, $pecah['berat'], 1, 0, 'C');
    $pdf->Cell(20, 10, $pecah['jumlah'], 1, 0, 'C');
    $pdf->Cell(30, 10, 'Rp. ' . number_format($pecah['subharga']), 1, 1, 'R');
}

// Tambahkan instruksi pembayaran
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Instruksi Pembayaran:', 0, 1);
$pdf->MultiCell(0, 10, 'Silahkan melakukan pembayaran sebesar Rp. ' . number_format($detail['total_pembelian']) . ' ke:', 0, 1);
$pdf->Cell(0, 10, '- Dana: 08568003904 (M/R Muhammad Ridwan)', 0, 1);
$pdf->Cell(0, 10, '- Bank BRI: 5635010400065 (M/R Muhammad Ridwan)', 0, 1);
$pdf->Ln(5);
$pdf->MultiCell(0, 10, 'Terima kasih telah berbelanja di toko kami!', 0, 1);

// Output PDF ke browser
$pdf->Output('I', 'Nota_Pembelian_' . $detail['id_pembelian'] . '.pdf');
?>
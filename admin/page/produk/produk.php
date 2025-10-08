<?php
// Pastikan file koneksi di-include
include 'koneksi.php'; // Sesuaikan path file

// Validasi koneksi
if (!isset($conn)) {
    die("Koneksi database tidak ditemukan.");
}

// Query untuk mengambil data produk
$result = mysqli_query($conn, "SELECT * FROM produk");

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<h2>Data Produk</h2>
<hr>
<a href="index.php?page=produk&aksi=tambah" class="btn btn-primary" style="margin-bottom: 10px;">Tambah Data</a>
<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama Produk</th>
                <th scope="col">Kategori Produk</th>
                <th scope="col">Harga</th>
                <th scope="col">Stok</th>
                <th scope="col">Berat</th>
                <th scope="col">Foto Produk</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                <td><?= htmlspecialchars($row['id_kategori']); ?></td>
                <td>Rp.<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($row['stok_produk']); ?></td>
                <td><?= htmlspecialchars($row['berat']); ?> kg</td>
                <td><img src="../../foto_produk/<?= htmlspecialchars($row['foto_produk']); ?>" width="100"></td>
                <td>
                    <a href="index.php?page=produk&aksi=ubah&id=<?= $row['id_produk']; ?>" 
                       class="btn btn-warning">Ubah</a>
                    <a href="index.php?page=produk&aksi=hapus&id=<?= $row['id_produk']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

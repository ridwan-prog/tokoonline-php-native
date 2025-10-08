<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tokoribj";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama_produk = $_POST['nama_produk'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok_produk = $_POST['stok_produk'];
    $berat = $_POST['berat'];
    $deskripsi = $_POST['deskripsi'];

    // Cek dan simpan foto produk
    $foto_produk = "";
    if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] == 0) {
        $foto_produk = $_FILES['foto_produk']['name'];
        $target_dir = "foto_produk/";
        $target_file = $target_dir . basename($foto_produk);

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $upload_temp = $_FILES['foto_produk']['tmp_name'];
        list($width, $height) = getimagesize($upload_temp);
        $new_width = 200;
        $new_height = 200;

        $image_p = imagecreatetruecolor($new_width, $new_height);
        $image = null;

        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if ($image_file_type == 'jpg' || $image_file_type == 'jpeg') {
            $image = imagecreatefromjpeg($upload_temp);
        } elseif ($image_file_type == 'png') {
            $image = imagecreatefrompng($upload_temp);
        } elseif ($image_file_type == 'gif') {
            $image = imagecreatefromgif($upload_temp);
        } else {
            echo "Format file tidak didukung.";
            exit();
        }

        imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

        if ($image_file_type == 'jpg' || $image_file_type == 'jpeg') {
            imagejpeg($image_p, $target_file);
        } elseif ($image_file_type == 'png') {
            imagepng($image_p, $target_file);
        } elseif ($image_file_type == 'gif') {
            imagegif($image_p, $target_file);
        }

        imagedestroy($image_p);
        imagedestroy($image);
    }

    // Query untuk menambah data ke tabel produk
    $sql = "INSERT INTO produk (nama_produk, id_kategori, harga, stok_produk, berat, foto_produk, deskripsi) 
            VALUES ('$nama_produk', '$id_kategori', '$harga', '$stok_produk', '$berat', '$foto_produk', '$deskripsi')";

    // Mengecek apakah query berhasil atau gagal
    if ($conn->query($sql)) {
        ?>
        <script type="text/javascript">
            alert("Data produk berhasil disimpan!");
            window.location.href = "?page=produk"; // Ganti dengan halaman produk yang sesuai
        </script>
        <?php
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Tutup koneksi
$conn->close();
?>


<!-- Form untuk menambah data produk -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
</head>
<body>
    <h2>Tambah Produk</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" required><br><br>

        <label>ID Kategori:</label><br>
        <input type="text" name="id_kategori" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" required><br><br>

        <label>Stok Produk:</label><br>
        <input type="number" name="stok_produk" required><br><br>

        <label>Berat:</label><br>
        <input type="number" name="berat" required><br><br>

        <label>Foto Produk:</label><br>
        <input type="file" name="foto_produk" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="4" cols="50"></textarea><br><br>

        <input type="submit" value="Tambah Produk">
    </form>
</body>
</html>
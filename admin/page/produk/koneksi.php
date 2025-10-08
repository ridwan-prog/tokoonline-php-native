<?php
$conn = mysqli_connect('localhost', 'root', '', 'tokoribj');

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

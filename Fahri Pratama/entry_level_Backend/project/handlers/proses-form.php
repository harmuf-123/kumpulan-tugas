<?php
// Tangani hanya jika method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $usia = $_POST['usia'] ?? '';

    echo "Halo $nama, usia kamu $usia tahun.<br>";
    echo "Metode yang digunakan: " . $_SERVER['REQUEST_METHOD'];
} else {
    echo "Akses tidak valid. Silakan isi formulir terlebih dahulu.";
}
?>

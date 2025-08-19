<?php
$nama = $_POST['nama'];
$umur = $_POST['umur'];
echo "Halo $nama, usia kamu $umur tahun.<br>";
echo "Metode request yang digunakan: " . $_SERVER['REQUEST_METHOD'];
?>

<?php
$nama = $_POST['nama'];
$usia = $_POST['usia'];
    echo "Nama $nama, usia $usia tahun.<br>";
    echo "Metode request yang digunakan adalah " . $_SERVER['REQUEST_METHOD'] . ".<br>";
?>
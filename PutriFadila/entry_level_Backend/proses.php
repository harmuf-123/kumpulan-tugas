<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
    $usia = isset($_POST['usia']) ? (int)$_POST['usia'] : 0;

    echo "Halo $nama, usia kamu $usia tahun.<br>";
    echo "Metode Request: " . $_SERVER['REQUEST_METHOD'];
} else {
    echo "Akses halaman ini lewat form dengan method POST.";
}
?>

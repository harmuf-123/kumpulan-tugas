<?php include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $usia = $_POST['usia'];

    echo "Halo $nama, usia kamu $usia tahun.<br>";
    echo "Metode request: " . $_SERVER['REQUEST_METHOD'];
} else {
    echo "Akses tidak valid.";
}
?>

</body>
</html>

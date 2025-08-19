<?php
// Nilai angka
$nilai = 78; // Ubah nilai ini sesuai kebutuhan

echo "<h3>Penilaian Berdasarkan Angka</h3>";
echo "Nilai: $nilai<br>";
if ($nilai > 85) {
    echo "Keterangan: Sangat Baik";
} elseif ($nilai > 70) {
    echo "Keterangan: Baik";
} elseif ($nilai > 50) {
    echo "Keterangan: Cukup";
} else {
    echo "Keterangan: Perlu perbaikan";
}

?>

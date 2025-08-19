<?php
$nilai = 76;


if ($nilai > 85) {
    echo "Sangat Baik";
} elseif ($nilai > 70) {
    echo "Baik";
} elseif ($nilai > 50) {
    echo "Cukup";
} else {
    echo "Perlu perbaikan";
}

echo "<br>";
$mutu = 'B';

switch ($mutu) {
    case 'A':
        echo "Nilai Mutu: Sangat Baik";
        break;
    case 'B':
        echo "Nilai Mutu: Baik";
        break;
    case 'C':
        echo "Nilai Mutu: Cukup";
        break;
    case 'D':
        echo "Nilai Mutu: Perlu Perbaikan";
        break;
    default:
        echo "Nilai Mutu tidak valid";
        break;
}
?>

<?php
$nilai = 87;
echo "nilai ujian: $nilai<br>";

if ($nilai > 85) {
    echo "Sangat Baik";
} elseif ($nilai > 70) {
    echo "Baik";
} elseif ($nilai > 50) {
    echo "Cukup";
} else {
    echo "Perlu perbaikan";
}
?>
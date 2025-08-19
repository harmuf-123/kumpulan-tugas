<?php

$nilai = 90; 

echo "Nilai Ujian: $nilai<br>";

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
<?php
function hitungLuasPersegi($sisi) {
    $luas = $sisi * $sisi;
    return $luas;
}

$hasil = hitungLuasPersegi(5);
echo "Luas persegi dengan sisi 5 adalah: $hasil";
?>

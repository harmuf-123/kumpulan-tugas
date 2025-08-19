<?php
function hitungLuasPersegi($sisi) {
    $luas = $sisi * $sisi;
    return $luas;

}
$sisi = 5;
$hasil = hitungLuasPersegi($sisi);
echo "Luas persegi dengan sisi $sisi adalah $hasil";
?>

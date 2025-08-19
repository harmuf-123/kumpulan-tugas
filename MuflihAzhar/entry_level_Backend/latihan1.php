<?php
$nama="Muflih";
$umur =17;
$status= true;
if($umur <= 18){
    $status = "Pelajar";
}else{
    $status = "bukan pelajar";
}

echo 
"Nama saya: $nama <br> 
 Umur Saya: $umur <br>
 Status Saya: $status <br>
"
?>
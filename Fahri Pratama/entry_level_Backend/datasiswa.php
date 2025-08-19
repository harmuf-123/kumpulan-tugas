<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $siswa = [
    ['nama' => 'azhar', 'jurusan' => 'RPL2'],
       ['nama' => 'fahri', 'jurusan' => 'RPL2'],
    ['nama' => 'putri', 'jurusan' => 'RPL2'],
    ['nama' => 'selbi', 'jurusan' => 'RP1L'],
    ['nama' => 'nabila', 'jurusan' => 'RPL1']
   
];
?> 
<table border="solid black 1px">

<tr>
    <th>Nama</th>
    <th>Jurusan</th>
</tr>
<?php 
foreach($siswa as $data){
    echo "<tr>";
    echo "<td>" . $data['nama'] . "</td>";
     echo "<td>" . $data['jurusan'] . "</td>";
        echo "</tr>";
}
?>
</table>
    
 
</body>
</html>
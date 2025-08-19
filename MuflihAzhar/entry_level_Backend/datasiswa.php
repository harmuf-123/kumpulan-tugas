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
    ['nama' => 'Aldi', 'jurusan' => 'RPL'],
    ['nama' => 'Tari', 'jurusan' => 'TKJ'],
    ['nama' => 'Azhar', 'jurusan' => 'RPL'],
    ['nama' => 'Panda', 'jurusan' => 'RPL'],
    ['nama' => 'Putri', 'jurusan' => 'RPL'],
    ['nama' => 'Shelby', 'jurusan' => 'RPL'],
    ['nama' => 'Nabila', 'jurusan' => 'RPL'],
];
?>
    
    <table border="1px solid black; padding=10px;">
            <tr>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
             <?php
            foreach ($siswa as $data) {
                echo "<tr>";
                echo "<td>" . $data['nama'] . "</td>";
                echo "<td>" . $data['jurusan'] . "</td>";
                echo "</tr>";
            }
            ?>

         
    </table>
</body>
</html>
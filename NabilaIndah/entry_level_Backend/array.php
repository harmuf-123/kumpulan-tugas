<?php
// Data siswa
$siswa = [
    ['nama' => 'Aldi', 'jurusan' => 'RPL'],
    ['nama' => 'Tari', 'jurusan' => 'TKJ'],
    ['nama' => 'Rina', 'jurusan' => 'DKV'],
    ['nama' => 'Bayu', 'jurusan' => 'RPL'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

    <h2>Daftar Siswa</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>

        <?php
        $no = 1;
        foreach ($siswa as $data) {
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>{$data['nama']}</td>";
            echo "<td>{$data['jurusan']}</td>";
            echo "</tr>";
            $no++;
        }
        ?>
    </table>

</body>
</html>

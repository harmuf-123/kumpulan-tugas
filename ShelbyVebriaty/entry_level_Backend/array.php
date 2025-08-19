<?php
$siswa = [
    ["nama" => "balqis", "jurusan" => "RPL"],
    ["nama" => "una", "jurusan" => "TKJ"],
    ["nama" => "thesa", "jurusan" => "DKV"],
    ["nama" => "akbar", "jurusan" => "TOI"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>Daftar Siswa</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php foreach ($siswa as $data): ?>
            <tr>
                <td><?= htmlspecialchars($data['nama']) ?></td>
                <td><?= htmlspecialchars($data['jurusan']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

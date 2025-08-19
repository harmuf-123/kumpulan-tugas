<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Nama dan Usia</title>
</head>
<body>

    <h1>Formulir Input</h1>

    <form action="proses.php" method="POST">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="usia">Usia:</label>
        <input type="number" id="usia" name="usia" required><br><br>

        <input type="submit" value="Kirim">
    </form>

</body>
</html>

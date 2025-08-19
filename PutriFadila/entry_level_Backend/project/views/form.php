<!DOCTYPE html>
<html>
<head>
    <title>Formulir</title>
</head>
<body>
    <h2>Form Input data diri</h2>
    <form action="handlers/proses-form.php" method="POST">
        <label for="nama">Nama:</label>
        <input type="text" name="nama" id="nama" required><br><br>
        
        <label for="usia">Usia:</label>
        <input type="number" name="usia" id="usia" required><br><br>
        
        <input type="submit" value="Kirim">
    </form>
</body>
</html>

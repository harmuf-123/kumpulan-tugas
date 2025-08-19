<?php include '../includes/header.php'; ?>

<form action="../handlers/proses-form.php" method="POST">
    <label for="nama">Nama:</label>
    <input type="text" id="nama" name="nama" required><br><br>

    <label for="usia">Usia:</label>
    <input type="number" id="usia" name="usia" required><br><br>

    <input type="submit" value="Kirim">
</form>

</body>
</html>

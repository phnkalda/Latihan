<!DOCTYPE html>
<html>
<head>
    <title>Lingkaran</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radius = $_POST['radius'];
    $luas = 3.14 * $radius * $radius;
    $keliling = 2 * 3.14 * $radius;

    echo "Luas Lingkaran: $luas<br><br>";
    echo "Keliling Lingkaran: $keliling<br><br>";
}
?>
    <form method="POST">
        <label>Jari-jari:</label>
        <input type="number" name="radius" required>
        <button type="submit">Hitung</button>
    </form>
</body>
</html>

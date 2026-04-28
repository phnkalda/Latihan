<!DOCTYPE html>
<html>
<head>
    <title>Segitiga</title>
</head>
<body>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alas = $_POST['alas'];
    $tinggi = $_POST['tinggi'];
    $sisi1 = $_POST['sisi1'];
    $sisi2 = $_POST['sisi2'];
    $sisi3 = $_POST['sisi3'];

    $luas = 0.5 * $alas * $tinggi;
    $keliling = $sisi1 + $sisi2 + $sisi3;

    echo "Luas Segitiga: $luas<br><br>";
    echo "Keliling Segitiga: $keliling<br><br>";
}
?>
    <form method="POST">
        <label>Alas:</label>
        <input type="number" name="alas" required>
        <br>
        <br>
        <label>Tinggi:</label>
        <input type="number" name="tinggi" required>
        <br>
        <br>
        <label>Sisi 1:</label>
        <input type="number" name="sisi1" required>
        <br>
        <br>
        <label>Sisi 2:</label>
        <input type="number" name="sisi2" required>
        <br>
        <br>
        <label>Sisi 3:</label>
        <input type="number" name="sisi3" required>
        <button type="submit">Hitung</button>
    </form>
</body>
</html>

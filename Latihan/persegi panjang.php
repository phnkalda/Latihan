<!DOCTYPE html>
<html>
<head>
    <title>Persegi Panjang</title>
</head>
<body>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $panjang = $_POST['panjang'];
    $lebar = $_POST['lebar'];
    $luas = $panjang * $lebar;
    $keliling = 2 * ($panjang + $lebar);

    echo "Luas Persegi Panjang: $luas<br><br>";
    echo "Keliling Persegi Panjang: $keliling<br><br>";
}
?>

    <form method="POST">
        <label>Panjang:</label>
        <input type="number" name="panjang" required>
        <br>
        <br>
        <label>Lebar:</label>
        <input type="number" name="lebar" required>
        <br>
        <br>
        <button type="submit">Hitung</button>
    </form>
</body>
</html>

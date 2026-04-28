<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percabangan</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $umur = $_POST['umur'];

        if ($umur < 15) {
            echo "Usia $umur adalah anak-anak. <br>";
        } else {
            echo "Usia $umur adalah usia produktif. <br>";
        }
    }
    ?>

    <form method="POST">
        <p>
            <label for="umur">Umur:</label>
            <input name="umur" type="text" size="3" id="umur"/>
        </p>
        <p>
            <input name="submit" type="submit" value="Submit"/>
        </p>
    </form>
</body>
</html>

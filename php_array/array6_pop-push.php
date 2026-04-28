<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    <?php
    $buah[0] = "jeruk";
    $buah[1] = "appel";
    $buah[2] = "nanas";

    print("<b>element array awal : </b><br>");
    // ganti jadi foreach, each() udh nggk bs di vers baru php //
    foreach($buah as $nilai) {
        print("$nilai <br>");
    }

    $buahku = $buah;
    array_pop($buahku);
    print("<b>setelah <u> array_pop : </u></b><br>");
    foreach($buahku as $nilai) {
        print("$nilai <br>");
    }

    $buahku = $buah;
    array_push($buahku, "durian");
    print("<b>setelah <u> array_push : </u></b><br>");
    foreach($buahku as $nilai) {
        print("$nilai <br>");
    }

    $buahku = $buah;
    array_shift($buahku);
    print("<b>setelah <u> array_shift : </u></b><br>");
    foreach($buahku as $nilai) {
        print("$nilai <br>");
    }
    ?>
</body>
</html>

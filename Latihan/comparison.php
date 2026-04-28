<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>comparison</title>
</head>
<body>
    <?php
    $a=12;
    $b=12;
    echo "nilai variable a = $a <br>";
    echo "nilai variable b = $b <br>";
    echo "<br>";
    echo "apakah kedua variable bernilai sama? <br>";
    if ($a == $b) {
        echo "benar, \$a sama dengan \$b <br>";
    } else {
       echo "salah, \$a tidak sama dengan \$b <br>"; 
    }
    echo"<br>";
    echo "apa kedua variable bernilai beda? <br>";
    if ($a !=$b) {
        echo"benar bahwa \$a tidak sama dengan \$b <br>";
    } else {
        echo"salah, \$a sama dengan \$b <br>";
    }
    ?>
</body>
</html>
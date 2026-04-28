<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>perulangan</title>
</head>
<body>
    <?php
    $i=0;
    while($i <= 5)
    {
        $jum = $i + 1;
        echo "1 + $i = $jum <br>";
        $i++;
    }
    $a=1;
    do
    {
        echo "cetak ke : $a <br>";
        $a++;
    }while($a <= 10)
    ?>
</body>
</html>
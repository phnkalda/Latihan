<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>percabangan</title>
</head>
<body>
    <?php
    $nilai1 = 2;
    $nilai2 = -7;
    echo "nilai 1 : $nilai1 <br>";
    echo "nilai 2 : $nilai2 <br><br>";

    if ( $nilai1 > $nilai2)
    {
        echo "$nilai1 > $nilai2 <br>";
    }
    else if($nilai2 < 0)
    {
    echo"$nilai2 = negatif";
    }
    ?>
</body>
</html>
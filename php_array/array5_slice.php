<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    <?php
    $data = array ("a", "b", "c", "d", "e");

    
    $potongan_1 = array_slice ($data, 2);
    $potongan_2 = array_slice ($data, 2, -1);
    $potongan_3 = array_slice ($data, -2, 1);
    $potongan_4 = array_slice ($data, 0, 3);

    echo"<br>\$data = ";
    for($i=0;$i<count($data);$i++) {
        echo"$data[$i]";
    }
echo"<br>\$potongan_1 = ";
for($i=0;$i<count($potongan_1);$i++) {
    echo"$potongan_1[$i]";
}

echo"<br>\$potongan_2 = ";
for($i=0;$i<count($potongan_2);$i++) {
    echo"$potongan_2[$i]";
}

echo"<br>\$potongan_3 = ";
for($i=0;$i<count($potongan_3);$i++) {
    echo"$potongan_3[$i]";
}

echo"<br>\$potongan_4 = ";
for($i=0;$i<count($potongan_4);$i++) {
    echo"$potongan_4[$i]";
}
?>
</body>
</html>
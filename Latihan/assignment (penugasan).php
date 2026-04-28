<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>penugasan</title>
</head>
<body>
   <?php
    $a = 20;
    echo "a = $a + 30 = ".($a+=30)."<br />";
    echo "a sekarang $a - 20 = ".($a-=20)."<br />";
    echo "a sekarang $a x 3 = ".($a*=3)."<br />";
    echo "a sekarang $a / 5 = ".($a/=5)."<br />";
    echo "a sekarang $a dibagi 4 sisanya =".($a%=4)."<br />";
    echo "nilai a terakhir: $a";
    ?> 
</body>
</html>
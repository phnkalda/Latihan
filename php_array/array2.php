<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    <?php
    $nama_bulan = array("januari", "februari", "maret", "april", "mei", "juni", "juli", "agustus", 
    "september", "oktober", "november", "desember");
    $bulan_ini = $nama_bulan[date("m")-1];
    echo"sekarang bulan <b> $bulan_ini</b>";
    ?>
</body>
</html>
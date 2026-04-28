<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    <?php
    $kota[0] = "jakarta";
    $kota[1] = "surabaya";
    $kota[2] = "lampung";
    $kota[3] = "pontianak";
    $kota[4] = "kalimantan";
    $kota[5] = "bandung";
   
    print("<b>elemen awal array : </b><br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    arsort($kotaku);
    print("<b>setelah <u> asort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    krsort($kotaku);
    print("<b>setelah <u> ksort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    krsort($kotaku);
    print("<b>setelah <u> krsort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    natsort($kotaku);
    print("<b>setelah <u> natsort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    natcasesort($kotaku);
    print("<b>setelah <u> natcasesort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    rsort($kotaku);
    print("<b>setelah <u> rsort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    $kotaku = $kota;
    sort($kotaku);
    print("<b>setelah <u> sort </b></u> :<br>");
    print_r($kota);
    print("<br><br>");
    ?>
</body>
</html>
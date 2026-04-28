<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>switch case</title>
</head>
<body>
    <?php
    $jur = "KA";

    switch($jur)
    {
        case"KA":
            echo "$jur = Komputer Akuntansi";break;
             case"MI":
            echo "$jur = Manajemen Informatika";break;
             case"TK":
            echo "$jur = Teknik Komputer";break;
             case"SI":
            echo "$jur = Sistem Informasi";break;
             case"TI":
            echo "$jur = Teknik Informatika";break;
            default :
            echo "$jur tidak terdaftar";
    }
    ?>
</body>
</html>
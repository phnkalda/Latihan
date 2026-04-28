<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>latihan 3</title>
</head>
<body>
<h2>
<?php 
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];         
echo '<p>Selamat Datang, '.$nama.'</p>'; 
echo '<p>Alamat anda saat ini : '.$alamat.'</p>'; ?></h2>
</body>
</html>

<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "mahasiswa";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("koneksi gagal : " . mysqli_connect_error());
} else {
    echo "koneksi berhasil";
}

mysqli_close($koneksi);

?>
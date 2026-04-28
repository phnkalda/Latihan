<?php

// buat koneksi dengan Mysql gunakan databases : mahasiswa
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

//jalankan query
$result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");

//tampilkan query
while ($row = mysqli_fetch_array($result))
{
    echo "$row[0] $row[1] $row[2] $row[3] $row[4]";
    echo "</br>";
}

?>
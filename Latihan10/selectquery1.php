<?php
// buat koneksi dengan mysql, gunakan database : mahasiswa

$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

//jalankan query 
$result = mysqli_query($koneksi, " SELECT * FROM tbl_mahasiswa");

//tampilkan query

while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){

    echo $row['id_mhs'] . "" . $row['nama_mhs'] . "" . $row["jenis_kelamin"] . "";
    echo $row['tgl_lahir'] . "" . $row['alamat'];
    echo "</br>";

}

?>
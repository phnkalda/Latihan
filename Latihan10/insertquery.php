<?php 
//buat koneksi dengan Mysql, gunakan database universitas
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Siapkan query
$query = "INSERT INTO tbl_mahasiswa (id_mhs, nama_mhs, jenis_kelamin, tgl_lahir, alamat) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

//buat prepare statements
mysqli_stmt_bind_param($stmt, "sssss", $id_mhs, $nama_mhs, $jenis_kelamin, $tgl_lahir, $alamat);

//siapkan data query
$id_mhs = "100003";
$nama_mhs = "Yoga Birawa";
$jenis_kelamin = "Laki laki";
$tgl_lahir = "1979-01-23";
$alamat = "Bandung";

//jalankan query
if (mysqli_stmt_execute($stmt)) {
    echo "Penambahan " . mysqli_stmt_affected_rows($stmt) . " data berhasil </br>";
} else {
    die('Query Error : ' . mysqli_errno($koneksi) . ' - ' . mysqli_error($koneksi));
}

// jalankan query untuk memeriksa hasil inputan
$result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");

// tampilkan query
while ($row = mysqli_fetch_row($result)) {
    echo "$row[0] $row[1] $row[2] $row[3] $row[4]";
    echo "<br />";
}

// tutup statements
mysqli_stmt_close($stmt);

// tutup koneksi
mysqli_close($koneksi);
?>
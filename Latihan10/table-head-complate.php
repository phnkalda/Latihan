<html>
<head>
<title>Table Heading</title>
</head>
<body>
<h1 align="center" style="color:blue">Tabel data mahasiswa</h1>
<table border='1' cellpadding='2' cellspacing='2' align='center' width='70%'>
<tr><th>No</th><th>Nama</th><th>Jenis Kelamin</th><th>Tanggal lahir</th><th>Alamat</th></tr>
<!-- bagian dinamis-->
<?php
// buat koneksi dengan MySQL, gunakan database: mahasiswa
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");
// jalankan query
$result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");
// tampilkan query
while ($isi=mysqli_fetch_array($result, MYSQLI_ASSOC)) {
$no = $isi['id_mhs'];
$nama = $isi['nama_mhs'];
$jeniskelamin = $isi['jenis_kelamin'];
$tanggallahir = $isi['tgl_lahir'];
$alamat = $isi['alamat'];
echo "<tr align='center'><td>$no</td><td>$nama</td><td>$jeniskelamin</td><td>$tanggallahir</td><td>$alamat</td></tr>";
}
?>
</table>
</body>
</html>
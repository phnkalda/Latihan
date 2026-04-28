<?php 

// Buat koneksi MySQL sesuaikan dengan database Anda
$koneksi = mysqli_connect("localhost", "root", "", "db_mahasiswa");

// Periksa koneksi
if (mysqli_connect_errno()) {
    echo "Gagal terhubung ke MySQL: " . mysqli_connect_error();
    exit();
}

// Buat prepare statement
$stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_mahasiswa (npm, nama_mhs, jenis_kelamin, tgl_lahir, alamat, notelp, status) VALUES (?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    echo "Gagal menyiapkan statement: " . mysqli_error($koneksi);
    exit();
}

// Hubungkan data dengan prepare statement
mysqli_stmt_bind_param($stmt, "sssssss", $npm, $nama, $jenis_kelamin, $tgl_lahir, $alamat, $no_telp, $status);

// Mengambil data query dari tabel
$nama          = $_POST['nama_mhs'];
$npm           = $_POST['npm'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tgl_lahir     = $_POST['tahun'].'-'. $_POST['bulan'].'-'. $_POST['tanggal'];
$alamat        = $_POST['alamat'];
$no_telp       = $_POST['notelp'];
$status        = $_POST['status'];

// Jalankan query untuk memeriksa hasil inputan
if (mysqli_stmt_execute($stmt)) {
    echo "Data berhasil dimasukkan.";
} else {
    echo "Gagal memasukkan data: " . mysqli_stmt_error($stmt);
}

// Tutup statement
mysqli_stmt_close($stmt);

// Tutup koneksi
mysqli_close($koneksi);

// Redirect ke halaman lain setelah operasi insert selesai
header("Location: tablehead_complate.php");
exit();

?>
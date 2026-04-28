<?php
// Ambil data file yang diunggah
$namaFile     = $_FILES['berkas']['name'];
$namaSementara = $_FILES['berkas']['tmp_name'];

// Tentukan direktori tujuan untuk menyimpan file
$dirUpload = "terupload/";

// Pindahkan file dari temporary storage ke direktori tujuan
$terupload = move_uploaded_file($namaSementara, $dirUpload . $namaFile);

// Cek apakah proses pengunggahan berhasil
if ($terupload) {
  echo "Upload berhasil!<br/>";
  echo "Link: <a href='" . $dirUpload . $namaFile . "'>" . $namaFile . "</a>";
} else {
  echo "Upload Gagal!";
}
?>
<?php
    // buat koneksi dengan MySQL, gunakan database: mahasiswa
    $koneksi = mysqli_connect('localhost', 'root', '', 'mahasiswa');

    // buat prepared statements
    $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_mahasiswa VALUES (?, ? ,? ,?, ?)");

    // hubungkan "data" dengan prepared statements
    mysqli_stmt_bind_param($stmt, "issss", $id_mhs, $nama_mhs, $jenis_kelamin, $tgl_lahir, $alamat);

    $id_mhs = $_POST['idmhs'];
    $nama_mhs = $_POST['nama'];
    $jenis_kelamin = $_POST['jeniskelamin'];
    $tgl_lahir = $_POST['tahun'].'-'.$_POST['bulan'].'-'.$_POST['tanggal'];
    $alamat = $_POST['alamat'];

    // jalankan query
    mysqli_stmt_execute($stmt);

    // cek hasil query
    if (!$stmt) {
        die('Query Error : '.mysqli_errno($koneksi).' - '.mysqli_error($koneksi));
    }
    else {
        echo "Penambahan ".mysqli_stmt_affected_rows($stmt)." data berhasil<br />";
    }

    // jalankan query untuk memeriksa hasil inputan
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");

    // tutup statements
    mysqli_stmt_close($stmt);

    // tutup koneksi
    mysqli_close($koneksi);
?>

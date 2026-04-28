<?php 
//membuat koneksi dengan myql sesuaikan dengan database anda
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

//periksa koneksi
if (!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'];

//jalankan query delete
$query = "DELETE FROM tbl_mahasiswa WHERE id_mhs='$id' ";
if (mysqli_query($koneksi, $query)){
    //jika berhasil dihapus
    echo "<script> 
        alert('Data berhasil dihapus!: " . mysqli_error($koneksi). "');
        window.location.href = 'tablehead_complate.php';
    </script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Heading</title>
</head>
<body>
    <h1 align="center" style="color: blue;">Table Data Mahasiswa</h1>
    
        <a href="input_database.html" style="margin-left: 300px; text-decoration:none;">Tambah Data</a>
        <!--Menu Tambah Data -->
    <table border="1" cellpadding="2" cellspacing="1" align="center" width="70%">
        <tr>
            <th>No</th>
            <th>Npm</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
        
        <!-- bagian dinamis -->
         <?php
         // buat koneksi dengan mysql
         $koneksi = mysqli_connect("localhost", "root", "", "db_mahasiswa");

         //jalankan query
         $result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");

         //inisialisasi no urut
         // $no =1;
         //tampilkan query
         while($isi = mysqli_fetch_array($result, MYSQLI_ASSOC)){
             $id            = $isi['id_mhs'];
             $npm           = $isi['npm'];
             $nama          = $isi['nama_mhs'];
             $jenis_kelamin = $isi['jenis_kelamin'];
             $tgl_lahir     = $isi['tgl_lahir'];
             $alamat        = $isi['alamat'];
             $status        = $isi['status'];
             $no_telp       = $isi['notelp'];

             echo "<tr align ='center'>
             
                <td>$id</td>
                <td>$npm</td>
                <td>$nama</td>
                <td>$jenis_kelamin</td>
                <td>$tgl_lahir</td>
                <td>$alamat</td>
                <td>$status</td>
                <td>$no_telp</td>

                <td>
                    <a href='edit.php?id={$isi["id_mhs"]}'>Edit</a> | 
                    <a href='hapus.php?id={$isi["id_mhs"]}'>Hapus</a>
                </td>
             
             </tr>";
         }
         
         ?>
    </table>
</body>
</html>
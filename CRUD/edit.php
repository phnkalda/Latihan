<?php 
//koneksi ke database

$koneksi = mysqli_connect("localhost", "root", "", "db_mahasiswa");

//ambil id dari parameter get
$id = $_GET['id'];

//ambil data berdasarkan id
$result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa WHERE id_mhs = '$id' ");
$data = mysqli_fetch_assoc($result);

//jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    //ambil data dari form
    $nama          = $_POST['nama_mhs'];
    $npm           = $_POST['npm'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tgl_lahir     = $_POST['tgl_lahir'];
    $alamat        = $_POST['alamat'];
    $no_telp       = $_POST['notelp'];
    $status        = $_POST['status'];

    $updateQuery = "UPDATE tbl_mahasiswa SET 
    nama_mhs      = '$nama',
    npm           = '$npm',
    jenis_kelamin = '$jenis_kelamin',
    tgl_lahir     = '$tgl_lahir',
    alamat        = '$alamat',
    notelp        = '$no_telp',
    status        = '$status'
    WHERE id_mhs  = '$id'
";

    if (mysqli_query($koneksi, $updateQuery)){
        //redirect ke halaman utama setelah berhasil
        header('Location: tablehead_complate.php');
        exit;
    }else {
        echo "Gagal mengupdate data" . mysqli_error($koneksi);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
</head>
<body>
     <form
      action=""
      method="POST"
    >
      <table border="1" cellpadding="1" cellspacing="2" align="center">
        <caption>
          <strong>Edit Data Mahasiswa</strong
          ><br />
        </caption>

        <tr>
          <td>Npm</td>
          <td><input type="text" name="npm" value="<?= $data['npm']?>" required></td>
        </tr>

        <tr>
          <td>Nama</td>
          <td><input type="text" name="nama_mhs" value="<?= $data['nama_mhs']?>" required></td>
        </tr>

        <tr>
          <td>Jenis Kelamin</td>
          <td>
            <select name="jenis_kelamin" id="" required>
                <option value="laki-laki" <?= $data['jenis_kelamin'] === 'laki-laki' ? 'selected' : '' ?>>Laki - Laki</option>              
                <option value="perempuan" <?= $data['jenis_kelamin'] === 'perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
          </td>
        </tr>

        <tr>
          <td>Tanggal lahir</td>
          <td><input type="date" name="tgl_lahir" value="<?= $data ['tgl_lahir']?>" required></td>
        </tr>

        <tr>
          <td>Alamat</td>
          <td><textarea name="alamat" id="" required><?= $data['alamat']?></textarea></td>
        </tr>

        <tr>
          <td>No Telepon</td>
          <td><input type="text" name="notelp" id="" value="<?= $data ['notelp']?>" required></td>
        </tr>

        <tr>
          <td>Status</td>
          <td>
            <select name="status" id="" required>
                <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>              
                <option value="non-aktif" <?= $data['status'] === 'non-aktif' ? 'selected' : '' ?>>Non-Aktif</option>
            </select>
          </td>
        </tr>

        <tr>
          <td colspan="2" align="center">
            <button type="submit">Simpan Perubahan</button>
            <a href="tablehead_complate.php" style="text-decoration: none;">Kembali</a>
          </td>
        </tr>
      </table>
    </form>

</body>
</html>
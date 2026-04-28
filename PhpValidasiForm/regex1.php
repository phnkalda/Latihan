<?php
$tanggallahir = $_POST['tanggal_lahir'];

if (!preg_match("([0-9]{2}|[0-9]{4})", $tanggallahir,)) 
{
    echo "Format yang anda masukkan salah ...";
}
else
{
    echo "Tanggal lahir anda: $tanggallahir<br />";
}
?>

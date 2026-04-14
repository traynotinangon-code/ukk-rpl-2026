<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "perpustakaan";

$koneksi = mysqli_connect($server,$user,$pass,$db);
if(!$koneksi){
    echo "Koneksi Error : ".mysqli_error($koneksi);
}

?>
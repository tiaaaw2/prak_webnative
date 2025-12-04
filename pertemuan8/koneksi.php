<?php
$server = "localhost";
$user = "root";
$password = "";
$db_name = "db_mahasiswa";

$koneksi = mysqli_connect($server, $user, $password, $db_name);

if(!$koneksi){
    die("Gagal terhubung ke database : " . mysqli_connect_error());
}

$sql = "SELECT * FROM tb_mahasiswa";
$result = mysqli_query($koneksi, $sql);


?>

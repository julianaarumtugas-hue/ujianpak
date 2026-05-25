<?php
$host ="localhost";
$users ="root";
$pass ="";
$db   ="tb_ujian";

$koneksi = mysqli_connect($host, $users, $pass, $db);
if (!$koneksi) {
    die("koneksi gagal: " . mhysqli_connect_eror());
}
?>
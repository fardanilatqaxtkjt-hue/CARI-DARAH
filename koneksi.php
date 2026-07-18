<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'cari_darah';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>

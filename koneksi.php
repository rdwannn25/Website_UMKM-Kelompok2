<?php
$host     = "localhost";
$user     = "root";
$password = ""; // Bawaan Laragon adalah kosong
$database = "db_kantinsehati";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database Laragon gagal: " . mysqli_connect_error());
}
?>
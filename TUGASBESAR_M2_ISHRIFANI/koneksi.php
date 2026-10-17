<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_rental_olahraga";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>
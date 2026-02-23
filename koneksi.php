<?php
$server = "localhost";
$user = "root";
$password = "";
$name_database = "penjualan_online";

$db = mysqli_connect($server, $user, $password, $name_database);

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
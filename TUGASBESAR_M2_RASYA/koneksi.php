
<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "cafeku";
$port = 3306;

$koneksi = new mysqli(
    $host,
    $user,
    $pass,
    $database,
    $port
);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
?>

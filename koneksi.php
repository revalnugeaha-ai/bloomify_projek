<?php
$host     = "localhost";
$user     = "root";
$password = ""; // Kosongkan secara default di Laragon
$database = "db_bloomify";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
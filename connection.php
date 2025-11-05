<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "tiket_konser";

$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}
?>
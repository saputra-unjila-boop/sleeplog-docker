<?php
$host = "db"; // Nama service database di docker-compose.yml
$user = "root";
$pass = "rootpassword";
$dbname = "sleeplog_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
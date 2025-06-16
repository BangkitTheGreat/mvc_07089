<?php
$host = "localhost";
$user = "root";     // sesuaikan dengan username DB kamu
$pass = "";         // biasanya kosong kalau di localhost
$db   = "kampus01";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

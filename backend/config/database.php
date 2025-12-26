<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "daily_grind_cafe";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

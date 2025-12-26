<?php
include "../config/database.php";

$name = $_POST['name'];

$query = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
$query->bind_param("s", $name);

echo $query->execute() ? "success" : "error";

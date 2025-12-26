<?php
include "../config/database.php";

$name = $_POST['name'];
$price = $_POST['price'];
$category_id = $_POST['category_id'];

$query = $conn->prepare("
    INSERT INTO menus (name, price, category_id, status)
    VALUES (?, ?, ?, 'available')
");
$query->bind_param("sii", $name, $price, $category_id);

echo $query->execute() ? "success" : "error";

<?php
include "../config/database.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$status = $_POST['status'];

$query = $conn->prepare("
    UPDATE menus SET name=?, price=?, status=? WHERE id=?
");
$query->bind_param("sisi", $name, $price, $status, $id);

echo $query->execute() ? "success" : "error";

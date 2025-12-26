<?php
include "../config/database.php";

$id = $_POST['id'];

$query = $conn->prepare("DELETE FROM menus WHERE id=?");
$query->bind_param("i", $id);

echo $query->execute() ? "success" : "error";

<?php
include "../config/database.php";

$data = [];
$result = $conn->query("
    SELECT menus.*, categories.name AS category 
    FROM menus 
    JOIN categories ON menus.category_id = categories.id
    WHERE status='available'
");

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

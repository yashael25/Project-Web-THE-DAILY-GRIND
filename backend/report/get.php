<?php
include "../config/database.php";

$data = [];
$result = $conn->query("
    SELECT id, total, payment_method, created_at
    FROM orders
    WHERE payment_status='paid'
    ORDER BY created_at DESC
");

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

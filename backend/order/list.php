<?php
include "../config/database.php";

$data = [];

$result = $conn->query("
    SELECT 
        o.id,
        o.order_code,
        o.total,
        o.payment_status,
        o.status,
        o.created_at,
        p.method
    FROM orders o
    LEFT JOIN payments p ON o.id = p.order_id
    ORDER BY o.created_at DESC
");

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

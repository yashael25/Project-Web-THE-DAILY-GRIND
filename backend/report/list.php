<?php
include "../config/database.php";

$data = [];

$result = $conn->query("
    SELECT 
        o.id,
        o.order_code,
        o.total,
        o.created_at,
        p.method AS payment_method,
        p.status AS payment_status
    FROM orders o
    JOIN payments p ON o.id = p.order_id
    WHERE p.status = 'success'
    ORDER BY o.created_at DESC
");

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

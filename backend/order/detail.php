<?php
include "../config/database.php";

$orderId = $_GET['order_id'];

$result = $conn->query("
    SELECT 
        m.name,
        oi.qty,
        oi.price
    FROM order_items oi
    JOIN menus m ON oi.menu_id = m.id
    WHERE oi.order_id='$orderId'
");

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

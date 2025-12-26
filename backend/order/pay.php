<?php

include "../config/database.php";

$id = $_POST['id'] ?? null;
if(!$id){
    echo "no id";
    exit;
}

// update orders
$conn->query("
    UPDATE orders 
    SET payment_status='paid'
    WHERE id='$id'
");

// cek hasil update
if($conn->affected_rows === 0){
    echo "order not updated";
    exit;
}

// update / insert payments
$check = $conn->query("SELECT id FROM payments WHERE order_id='$id'");

if ($check->num_rows == 0) {
    $conn->query("
        INSERT INTO payments (order_id, method, status, paid_at)
        VALUES ('$id','cash','success',NOW())
    ");
} else {
    $conn->query("
        UPDATE payments 
        SET status='success', paid_at=NOW()
        WHERE order_id='$id'
    ");
}

echo "success";

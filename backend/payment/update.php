<?php
include "../config/database.php";

$orderId = $_POST['order_id'];
$status = $_POST['status'];

$conn->query("UPDATE payments SET status='$status', paid_at=NOW()
              WHERE order_id='$orderId'");

$conn->query("UPDATE orders SET status='paid'
              WHERE id='$orderId'");

echo "success";

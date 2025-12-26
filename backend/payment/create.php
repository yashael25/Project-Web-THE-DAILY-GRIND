<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['last_order_id'])){
    echo "error";
    exit;
}

$orderId = $_SESSION['last_order_id'];
$method = $_POST['method'];

$conn->query("
    INSERT INTO payments (order_id, method)
    VALUES ('$orderId','$method')
");

echo "success";

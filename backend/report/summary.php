<?php
include "../config/database.php";

// ambil semua order yang SUDAH DIBAYAR (PER ORDER, BUKAN DIGABUNG)
$orders = [];
$q = $conn->query("
    SELECT 
        id,
        order_code,
        total,
        payment_method,
        created_at
    FROM orders
    WHERE payment_status = 'paid'
    ORDER BY created_at DESC
");

while($row = $q->fetch_assoc()){
    $orders[] = $row;
}

// hitung total pendapatan
$total = $conn->query("
    SELECT SUM(total) AS total
    FROM orders
    WHERE payment_status = 'paid'
")->fetch_assoc()['total'] ?? 0;

// kirim ke frontend
echo json_encode([
    "orders" => $orders,
    "total" => $total
]);

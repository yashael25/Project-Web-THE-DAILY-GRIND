<?php include "../backend/auth/check.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="menu.php">Menu</a>
    <a href="category.php">Kategori</a>
    <a href="order.php">Order</a>
    <a href="report.php">Laporan</a>
    <a href="../backend/auth/logout.php">Logout</a>

</div>

<div class="content">
    <h1>Dashboard</h1>
    <div class="cards">
        <div class="card">Total Order<br><span id="totalOrder">0</span></div>
        <div class="card">Order Pending<br><span id="pending">0</span></div>
        <div class="card">Pendapatan<br><span id="income">Rp0</span></div>
    </div>
</div>

<script>
fetch('../backend/order/list.php')
.then(res=>res.json())
.then(data=>{
    totalOrder.textContent = data.length;
    pending.textContent = data.filter(o=>o.status==='pending').length;
    income.textContent = "Rp" + data.reduce((s,o)=>s+parseInt(o.total),0).toLocaleString('id-ID');
});
</script>
</body>
</html>

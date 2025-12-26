<?php include "../backend/auth/check.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="menu.php">Menu</a>
    <a href="category.php">Kategori</a>
    <a href="order.php">Order</a>
    <a href="report.php" class="active">Laporan</a>
    <a href="../backend/auth/logout.php">Logout</a>
</div>

<div class="content">
    <h1>Laporan Penjualan</h1>
<button onclick="window.print()">Print Laporan</button>

    <table>
        <thead>
            <tr>
                <th>ID Order</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody id="reportData"></tbody>
    </table>

    <h3>Total Pendapatan: <span id="totalIncome">Rp0</span></h3>
</div>

<script>
const reportData = document.getElementById("reportData");
const totalPendapatan = document.getElementById("totalPendapatan");

fetch("../backend/report/list.php")
.then(res => res.json())
.then(data => {
    let total = 0;

    reportData.innerHTML = data.map(o => {
        total += parseInt(o.total);
        return `
            <tr>
                <td>${o.order_code}</td>
                <td>Rp${parseInt(o.total).toLocaleString('id-ID')}</td>
                
                <td>${new Date(o.created_at).toLocaleString('id-ID')}</td>
            </tr>
        `;
    }).join("");

    document.getElementById("totalIncome").textContent =
        "Rp" + total.toLocaleString("id-ID");
});

</script>


</body>
</html>

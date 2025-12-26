<?php include "../backend/auth/check.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Order</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="menu.php">Menu</a>
    <a href="category.php">Kategori</a>
    <a href="order.php" class="active">Order</a>
    <a href="report.php">Laporan</a>
    <a href="../backend/auth/logout.php">Logout</a>

</div>

<div class="content">
    <h1>Order Masuk</h1>

   <table>
    <thead>
        <tr>
            <th>ID Order</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status Bayar</th>
            <th>Status Order</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="orderData"></tbody>
</table>

<div id="detailBox"></div>

</div>

<script>
const orderData = document.getElementById("orderData");
const detailBox = document.getElementById("detailBox");

function loadOrders(){
    fetch("../backend/order/list.php")
    .then(res => res.json())
    .then(data => {
        orderData.innerHTML = data.map(o => `
            <tr>
                <!-- ID ORDER -->
                <td>${o.id}</td>

                <!-- TANGGAL -->
                <td>${new Date(o.created_at).toLocaleString('id-ID')}</td>

                <!-- TOTAL -->
                <td>Rp${parseInt(o.total).toLocaleString('id-ID')}</td>

                

                <!-- STATUS BAYAR -->
                <td>
                    ${o.payment_status === 'paid'
                        ? '<span style="color:green;font-weight:bold">PAID</span>'
                        : '<span style="color:red;font-weight:bold">UNPAID</span>'}
                </td>

                <!-- STATUS ORDER -->
                <td>${o.status}</td>

                <!-- AKSI -->
                <td>
                    <button onclick="detail(${o.id})">Detail</button>

                    ${o.payment_status !== 'paid'
                        ? `<button onclick="pay(${o.id})">Mark Paid</button>`
                        : ''}

                    ${o.status === 'pending'
                        ? `<button onclick="done(${o.id})">Done</button>`
                        : ''}
                </td>
            </tr>
        `).join("");
    });
}


function pay(id){
    const data = new URLSearchParams();
    data.append("id", id);

    fetch("../backend/order/pay.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(res => {
        console.log(res);
        if(res === "success"){
            loadOrders();
        } else {
            alert("Gagal update payment");
        }
    });
}


function detail(id){
    fetch(`../backend/order/detail.php?order_id=${id}`)
    .then(res => res.json())
    .then(items => {
        detailBox.innerHTML = `
            <h3>Detail Order</h3>
            <ul>
                ${items.map(i => `
                    <li>${i.name} x${i.qty}
                    (Rp${parseInt(i.price).toLocaleString('id-ID')})</li>
                `).join("")}
            </ul>
        `;
    });
}

function done(id){
    if(!confirm("Tandai order selesai?")) return;

    const data = new URLSearchParams();
    data.append("id", id);
    data.append("status", "done");

    fetch("../backend/order/update_status.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(res => {
        if(res === "success") loadOrders();
        else alert("Gagal update status");
    });
}

loadOrders();
</script>


</body>
</html>

<?php include "../backend/auth/check.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Menu</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="menu.php" class="active">Menu</a>
    <a href="category.php">Kategori</a>
    <a href="order.php">Order</a>
    <a href="report.php">Laporan</a>
    <a href="../backend/auth/logout.php">Logout</a>

</div>

<div class="content">
    <h1>Manajemen Menu</h1>
    <h2>Tambah Menu</h2>

<form id="menuForm" class="form-menu">
    <input type="text" id="name" placeholder="Nama menu" required>
    <input type="number" id="price" placeholder="Harga" required>

    <select id="category">
        <option value="1">Coffee</option>
        <option value="2">Non-Coffee</option>
        <option value="3">Snack</option>
        <option value="4">Dessert</option>
        <option value="5">Main Course</option>
    </select>

    <button type="submit">Tambah</button>
</form>
    <table>
        <thead>
           <tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
        </thead>
        <tbody id="menuData"></tbody>
    </table>
</div>

<script>
const menuData = document.getElementById("menuData");
const menuForm = document.getElementById("menuForm");

function loadMenu(){
    fetch('../backend/menu/get.php')
    .then(res => res.json())
    .then(data => {
        menuData.innerHTML = data.map(m => `
            <tr>
                <td>${m.name}</td>
                <td>Rp${parseInt(m.price).toLocaleString('id-ID')}</td>
                <td>${m.status}</td>
                <td>
                    <button onclick="hapus(${m.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    });
}

menuForm.addEventListener("submit", e => {
    e.preventDefault();

    const data = new URLSearchParams();
    data.append("name", name.value);
    data.append("price", price.value);
    data.append("category_id", category.value);

    fetch("../backend/menu/create.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(res => {
        if(res === "success"){
            menuForm.reset();
            loadMenu();
        } else {
            alert("Gagal tambah menu");
        }
    });
});

function hapus(id){
    if(!confirm("Yakin hapus menu ini?")) return;

    const data = new URLSearchParams();
    data.append("id", id);

    fetch("../backend/menu/delete.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(res => {
        if(res === "success") loadMenu();
        else alert("Gagal hapus");
    });
}

loadMenu();
</script>

</body>
</html>

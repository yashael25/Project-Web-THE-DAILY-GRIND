<?php include "../backend/auth/check.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Kategori</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="menu.php">Menu</a>
    <a href="category.php" class="active">Kategori</a>
    <a href="order.php">Order</a>
    <a href="report.php">Laporan</a>
    <a href="../backend/auth/logout.php">Logout</a>
</div>

<div class="content">
    <h1>Manajemen Kategori</h1>

    <form id="catForm">
        <input type="text" id="name" placeholder="Nama kategori" required>
        <button type="submit">Tambah</button>
    </form>

    <table>
        <thead>
            <tr><th>Nama</th><th>Aksi</th></tr>
        </thead>
        <tbody id="catData"></tbody>
    </table>
</div>

<script>
const catData = document.getElementById("catData");

function loadCategory(){
    fetch("../backend/category/get.php")
    .then(res=>res.json())
    .then(data=>{
        catData.innerHTML = data.map(c=>`
            <tr>
                <td>${c.name}</td>
                <td>
                    <button onclick="hapus(${c.id})">Hapus</button>
                </td>
            </tr>
        `).join("");
    });
}

catForm.addEventListener("submit", e=>{
    e.preventDefault();

    const data = new URLSearchParams();
    data.append("name", name.value);

    fetch("../backend/category/create.php", {
        method: "POST",
        body: data
    })
    .then(()=>{ catForm.reset(); loadCategory(); });
});

function hapus(id){
    if(!confirm("Hapus kategori ini?")) return;

    const data = new URLSearchParams();
    data.append("id", id);

    fetch("../backend/category/delete.php", {
        method: "POST",
        body: data
    })
    .then(()=> loadCategory());
}

loadCategory();
</script>

</body>
</html>

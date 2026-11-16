<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "db_restaurant"; 

$conn = mysqli_connect($host, $user, $password, $db);
$query = "SELECT * FROM menu";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Restaurant & Cafe - Daftar Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #5c4033;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }
        .navbar nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .btn-add {
            background-color: #5c4033;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .table-menu {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-menu th, .table-menu td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table-menu th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
        }
        .action-links a {
            text-decoration: none;
            margin-right: 10px;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #333;
        }
        .btn-hapus {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h2>Restaurant & Cafe</h2>
        <nav>
            <a href="/menu">Daftar Menu</a>
            <a href="/admin">Admin Panel</a>
        </nav>
    </header>

    <main class="container">
        <div class="content-card">
            <div class="header-flex">
                <h2>Menu Book Management</h2>
                <a href="/input" class="btn-add">+ Tambah Menu Baru</a>
            </div>

            <table class="table-menu">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(isset($result)) {
                        while ($row = mysqli_fetch_assoc($result)) : 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_menu'] ?? ''; ?></td>
                        <td><?= $row['kategori'] ?? ''; ?></td>
                        <td><?= $row['deskripsi'] ?? ''; ?></td>
                        <td>Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.'); ?></td>
                        <td class="action-links">
                            <a href="/edit?id=<?= $row['id'] ?? 1; ?>" class="btn-edit">Edit</a>
                            <a href="#" class="btn-hapus" onclick="return confirm('Yakin mau hapus menu ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
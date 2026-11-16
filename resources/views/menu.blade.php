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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Book - Resto & Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f7f3ee; font-family: Merriweather, serif; margin: 0; padding: 0;">

    <header class="navbar" style="background: #5c4033; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0; font-size: 20px; color: white;">Resto & Cafe</h2>
        <nav>
            <a href="/menu" style="color: white; text-decoration: none; margin-right: 20px; font-weight: bold;">Menu</a>
            <a href="/admin" style="color: #f7f3ee; text-decoration: none;">Admin Panel</a>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
        <div style="margin-bottom: 30px;">
            <h2 style="font-size: 32px; color: #333; margin-bottom: 5px;">Menu Book</h2>
            <p style="color: #666; font-size: 16px;">Daftar makanan dan minuman</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
            <!-- Looping data menu dari database -->
            @if(isset($result))
                @while($row = mysqli_fetch_assoc($result))
                    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <h3 style="margin-top: 0; color: #5c4033;">{{ $row['nama_menu'] ?? 'Nama Menu' }}</h3>
                        <p style="color: #666; font-size: 14px;">{{ $row['deskripsi'] ?? 'Deskripsi menu' }}</p>
                        <p style="font-weight: bold; color: #333;">Rp {{ number_format($row['harga'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                @endwhile
            @endif
        </div>
    </main>

</body>
</html>
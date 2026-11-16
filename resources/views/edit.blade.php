<?php
include 'connection.php';

$id = $_GET['id'];
$query = "SELECT * FROM menu WHERE id = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama_menu = $_POST['nama_menu'];
    $kategori  = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga     = $_POST['harga'];

    $updateQuery = "UPDATE menu SET nama_menu='$nama_menu', kategori='$kategori', deskripsi='$deskripsi', harga='$harga' WHERE id=$id";
    
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: index.php");
    } else {
        echo "Gagal update menu: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu - Resto & Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <h2>Restaurant & Cafe</h2>
    </header>
    
    <main class="container">
        <div class="form-card">
            <h2>Edit Menu</h2>
            <p class="subtitle">Perbarui informasi menu makanan atau minuman.</p>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Menu Name</label>
                    <input type="text" name="nama_menu" value="<?= $data['nama_menu']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="kategori" required>
                        <option value="Makanan" <?= ($data['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                        <option value="Minuman" <?= ($data['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                        <option value="Dessert" <?= ($data['kategori'] == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="deskripsi" rows="3" required><?= $data['deskripsi']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
                </div>

                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                <a href="index.php" class="btn-back">Batal</a>
            </form>
        </div>
    </main>
</body>
</html>
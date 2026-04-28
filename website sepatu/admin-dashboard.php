<?php
session_start();
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location:index.php");
    exit();
}

// --- LOGIC TAMBAH PRODUK ---
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    mysqli_query($koneksi, "INSERT INTO products (name, price, stock) VALUES ('$name', '$price', '$stock')");
    header("location:admin-dashboard.php");
}

// --- LOGIC UPDATE STOK/HARGA ---
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    mysqli_query($koneksi, "UPDATE products SET price='$price', stock='$stock' WHERE id='$id'");
    header("location:admin-dashboard.php");
}

// --- LOGIC HAPUS PRODUK ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM products WHERE id='$id'");
    header("location:admin-dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: white; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #1e1e1e; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #333; }
        th { background: #333; color: #ffd700; }
        input { background: #333; color: white; border: 1px solid #555; padding: 5px; }
        button { cursor: pointer; padding: 5px 10px; }
        .btn-green { background: #28a745; color: white; border: none; }
        .btn-red { background: #dc3545; color: white; border: none; text-decoration: none; padding: 6px 10px; display:inline-block;}
        .nav { margin-bottom: 20px; }
        .nav a { background: #ffd700; color: black; padding: 10px; text-decoration: none; font-weight: bold; margin-right: 10px; }
    </style>
</head>
<body>

<div class="nav">
    <a href="index.php">🏠 Toko</a>
    <a href="orders_admin.php">📋 Kelola Order</a>
    <a href="profile.php?logout=true" style="background:red; color:white;">Logout</a>
</div>

<h2>Tambah Produk Baru</h2>
<form method="POST" style="background: #1e1e1e; padding: 20px; border: 1px solid #ffd700;">
    <input type="text" name="name" placeholder="Nama Produk" required>
    <input type="number" name="price" placeholder="Harga" required>
    <input type="number" name="stock" placeholder="Stok" required>
    <button type="submit" name="add_product" class="btn-green">Simpan</button>
</form>

<h2>Daftar Produk</h2>
<table>
    <tr>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM products");
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <form method="POST">
            <td><?php echo $d['name']; ?></td>
            <td><input type="number" name="price" value="<?php echo $d['price']; ?>"></td>
            <td><input type="number" name="stock" value="<?php echo $d['stock']; ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                <button type="submit" name="update_product" class="btn-green">Update</button>
                <a href="admin-dashboard.php?delete=<?php echo $d['id']; ?>" class="btn-red" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </form>
    </tr>
    <?php } ?>
</table>

</body>
</html>
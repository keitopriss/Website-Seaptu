<?php
session_start();
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location:index.php");
    exit();
}

// --- UPDATE STATUS ---
if (isset($_GET['kirim'])) {
    $id = $_GET['kirim'];
    mysqli_query($koneksi, "UPDATE orders SET status='Dalam Pengiriman' WHERE id='$id'");
    header("location:orders_admin.php");
}
if (isset($_GET['selesai'])) {
    $id = $_GET['selesai'];
    mysqli_query($koneksi, "UPDATE orders SET status='Selesai Dikirim' WHERE id='$id'");
    header("location:orders_admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Order (Admin)</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: white; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #1e1e1e; }
        th, td { padding: 10px; border: 1px solid #333; }
        th { background: #333; color: #ffd700; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 0.9em; }
        .btn-blue { background: #007bff; color: white; }
        .btn-green { background: #28a745; color: white; }
    </style>
</head>
<body>

<h2>Kelola Pesanan Masuk & Pengiriman</h2>
<a href="admin-dashboard.php" style="color: #ffd700;">Kembali ke Dashboard</a><br><br>

<table>
    <tr>
        <th>Kode</th>
        <th>Pembeli</th>
        <th>Produk</th>
        <th>Alamat</th>
        <th>Status Saat Ini</th>
        <th>Aksi</th>
    </tr>
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM orders ORDER BY id DESC");
    while($o = mysqli_fetch_assoc($q)){
    ?>
    <tr>
        <td><?php echo $o['order_code']; ?></td>
        <td><?php echo $o['customer_name']; ?></td>
        <td><?php echo $o['product_name']; ?></td>
        <td><?php echo $o['address']; ?></td>
        <td style="font-weight:bold; color:#ffd700;"><?php echo $o['status']; ?></td>
        <td>
            <?php if($o['status'] == 'Menunggu Diproses') { ?>
                <a href="orders_admin.php?kirim=<?php echo $o['id']; ?>" class="btn btn-blue">🚀 Kirim</a>
            <?php } elseif ($o['status'] == 'Dalam Pengiriman') { ?>
                <a href="orders_admin.php?selesai=<?php echo $o['id']; ?>" class="btn btn-green">✅ Selesai</a>
            <?php } else { ?>
                <span>-</span>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
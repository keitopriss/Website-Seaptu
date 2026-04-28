<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status'])) {
    header("location:profile.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesanan Saya</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: white; padding: 20px; }
        .card { background: #1e1e1e; padding: 15px; margin-bottom: 10px; border-left: 5px solid #ffd700; }
        .status { font-weight: bold; color: #ffd700; }
    </style>
</head>
<body>

<h2>Pesanan Saya (<?php echo $_SESSION['username']; ?>)</h2>
<a href="index.php" style="color: #ffd700;">Kembali ke Toko</a><br><br>

<?php
// Ambil pesanan HANYA milik user yang login
$q = mysqli_query($koneksi, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");

if(mysqli_num_rows($q) == 0) {
    echo "Belum ada pesanan.";
}

while($o = mysqli_fetch_assoc($q)){
?>
    <div class="card">
        <h3><?php echo $o['product_name']; ?> (<?php echo $o['order_code']; ?>)</h3>
        <p>Harga: Rp <?php echo number_format($o['price']); ?></p>
        <p>Alamat: <?php echo $o['address']; ?></p>
        <p>Status: <span class="status"><?php echo $o['status']; ?></span></p>
        <small>Dipesan pada: <?php echo $o['order_date']; ?></small>
    </div>
<?php } ?>

</body>
</html>
<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Feet Shop ID</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: #e0e0e0; margin: 0; }
        header { background: #1e1e1e; padding: 20px; text-align: center; border-bottom: 3px solid #ffd700; }
        .products { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; padding: 20px; max-width: 1000px; margin: auto; }
        .product { background: #1e1e1e; padding: 15px; border-radius: 10px; text-align: center; border: 1px solid #333; }
        .price { color: #ffd700; font-weight: bold; font-size: 1.2em; }
        button { background: #ffd700; border: none; padding: 10px; width: 100%; font-weight: bold; cursor: pointer; }
        nav a { color: #e0e0e0; margin: 0 10px; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <h1 style="color: #ffd700;">FEET SHOP ID</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <a href="admin-dashboard.php">Admin Panel</a>
        <?php } else { ?>
            <a href="orders_user.php">Pesanan Saya</a>
        <?php } ?>
        <a href="profile.php">Akun Saya</a>
    </nav>
</header>

<div class="products">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM products");
    while($item = mysqli_fetch_assoc($query)){
    ?>
    <div class="product">
        <h3><?php echo $item['name']; ?></h3>
        <p class="price">Rp <?php echo number_format($item['price']); ?></p>
        <p>Stok: <?php echo $item['stock']; ?></p>
        
        <?php if($item['stock'] > 0) { ?>
            <button onclick="beliProduk(<?php echo $item['id']; ?>, '<?php echo $item['name']; ?>')">🛒 Beli Sekarang</button>
        <?php } else { ?>
            <button style="background: #333; color: #888; cursor: not-allowed;">Stok Habis</button>
        <?php } ?>
    </div>
    <?php } ?>
</div>

<script>
    function beliProduk(idProduk, namaProduk) {
        // Cek Login via PHP session yang disisipkan ke JS
        var isLoggedIn = "<?php echo isset($_SESSION['status']); ?>";
        
        if(!isLoggedIn){
            alert("Silakan Login Terlebih Dahulu!");
            window.location.href = "profile.php";
            return;
        }

        var alamat = prompt("Masukkan Alamat Pengiriman untuk " + namaProduk + ":");
        if(alamat && alamat.trim() !== ""){
            // Redirect ke file pemroses pembelian
            window.location.href = "proses_beli.php?id=" + idProduk + "&alamat=" + encodeURIComponent(alamat);
        }
    }
</script>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

// Pastikan user login
if (!isset($_SESSION['status'])) {
    header("location:profile.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$product_id = $_GET['id'];
$address = $_GET['alamat'];
$order_code = "#ORD-" . rand(1000, 9999);

// 1. Ambil Data Produk (Harga & Stok)
$q_prod = mysqli_query($koneksi, "SELECT * FROM products WHERE id='$product_id'");
$prod = mysqli_fetch_assoc($q_prod);

if ($prod['stock'] > 0) {
    // 2. Kurangi Stok
    $new_stock = $prod['stock'] - 1;
    mysqli_query($koneksi, "UPDATE products SET stock='$new_stock' WHERE id='$product_id'");

    // 3. Masukkan ke Tabel Orders
    $nama_produk = $prod['name'];
    $harga = $prod['price'];

    $query_order = "INSERT INTO orders (order_code, user_id, customer_name, product_name, price, address, status) 
                    VALUES ('$order_code', '$user_id', '$username', '$nama_produk', '$harga', '$address', 'Menunggu Diproses')";
    
    if(mysqli_query($koneksi, $query_order)){
        echo "<script>alert('Pesanan Berhasil!'); window.location.href='orders_user.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>alert('Stok Habis!'); window.location.href='index.php';</script>";
}
?>
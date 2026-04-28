<?php
session_start();
include 'koneksi.php';

// --- LOGIC LOGOUT ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("location:profile.php");
    exit();
}

// --- LOGIC LOGIN ---
if (isset($_POST['login'])) {
    $email = $_POST['email']; // Kita pakai email sebagai username/identitas
    $password = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$email' AND password='$password'");
    $cek = mysqli_num_rows($q);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($q);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";
        
        // Redirect sesuai role
        if($data['role'] == 'admin'){
            header("location:admin-dashboard.php");
        } else {
            header("location:index.php");
        }
    } else {
        echo "<script>alert('Email atau Password Salah!');</script>";
    }
}

// --- LOGIC REGISTER ---
if (isset($_POST['register'])) {
    $email = $_POST['reg_email'];
    $password = $_POST['reg_pass'];
    
    // Cek email kembar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$email'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO users (username, password, role) VALUES ('$email', '$password', 'user')");
        if($insert){
            echo "<script>alert('Daftar Berhasil! Silakan Login.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Akun Saya - Feet Shop ID</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: #e0e0e0; display: flex; justify-content: center; padding-top: 50px; }
        .container { background: #1e1e1e; padding: 30px; border-radius: 10px; width: 400px; border: 1px solid #ffd700; }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #333; color: white; border: none; }
        button { width: 100%; padding: 10px; background: #ffd700; color: black; font-weight: bold; border: none; cursor: pointer; margin-top: 10px; }
        .nav { text-align: center; margin-bottom: 20px; }
        .nav a { color: #ffd700; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>

<div class="container"> 
    <div class="nav">
        <a href="index.php">🏠 Home</a>
    </div>

    <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login") { ?>
        <h2 style="text-align: center;">Halo, <?php echo $_SESSION['username']; ?></h2>
        <p style="text-align: center;">Status: <b><?php echo strtoupper($_SESSION['role']); ?></b></p>
        
        <?php if($_SESSION['role'] == 'admin') { ?>
            <a href="admin-dashboard.php"><button>Ke Dashboard Admin</button></a>
        <?php } else { ?>
            <a href="orders_user.php"><button>Lihat Pesanan Saya</button></a>
        <?php } ?>

        <a href="profile.php?logout=true"><button style="background: #dc3545; color: white;">Logout</button></a>

    <?php } else { ?>
        <h2 style="text-align: center; color: #ffd700;">LOGIN / DAFTAR</h2>
        
        <form method="POST">
            <label>Email</label>
            <input type="text" name="email" placeholder="admin / user" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="admin123 / user123" required>
            <button type="submit" name="login">Masuk</button>
        </form>

        <hr style="border-color: #333; margin: 20px 0;">

        <h3 style="text-align:center;">Buat Akun Baru</h3>
        <form method="POST">
            <input type="text" name="reg_email" placeholder="Email Baru" required>
            <input type="password" name="reg_pass" placeholder="Password Baru" required>
            <button type="submit" name="register" style="background: #333; color: white; border: 1px solid #ffd700;">Daftar</button>
        </form>
    <?php } ?>
</div>

</body>
</html>
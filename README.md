# Website-Seaptu 👟

Platform e-commerce toko sepatu online bernama **FEET SHOP ID** yang dibangun menggunakan HTML, PHP, dan JavaScript dengan sistem manajemen pesanan dan pengiriman terintegrasi.

---

## 📋 Deskripsi Proyek

**Website-Seaptu** adalah sebuah e-commerce platform toko sepatu online yang memungkinkan pelanggan membeli sepatu secara online dengan sistem manajemen pesanan dan pengiriman yang terintegrasi. Platform ini dilengkapi dengan fitur admin dashboard untuk mengelola inventory dan pesanan pelanggan.

---

## 🛠️ Komposisi Teknologi

| Bahasa | Persentase |
|--------|-----------|
| **HTML** | 60.7% |
| **PHP** | 22.9% |
| **JavaScript** | 16.4% |

**Stack Teknologi:**
- **Backend**: PHP dengan MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Database**: MySQL (feet_shop_db)
- **Local Storage**: localStorage untuk simulasi database

---

## ✨ Fitur-Fitur Utama

### 1. **Halaman Beranda (index.php)**
- ✅ Menampilkan daftar produk sepatu dari database
- ✅ Sistem stok real-time (menampilkan jumlah stok tersisa)
- ✅ Harga produk dalam format Rupiah
- ✅ Tombol "🛒 Beli Sekarang" untuk membeli produk
- ✅ Validasi login sebelum checkout
- ✅ Input alamat pengiriman saat membeli

### 2. **Sistem Autentikasi**
- ✅ Halaman login untuk pengguna dan admin
- ✅ Halaman register untuk membuat akun baru
- ✅ Session management untuk kontrol akses
- ✅ Perbedaan role antara **admin** dan **user**

### 3. **Dashboard Admin (admin-dashboard.php)**
- ✅ **Tambah Produk Baru** - Admin dapat menambahkan sepatu baru ke katalog
- ✅ **Update Harga & Stok** - Admin dapat mengubah harga dan jumlah stok
- ✅ **Hapus Produk** - Admin dapat menghapus produk dari toko
- ✅ **Kelola Order** - Admin dapat melihat dan mengelola pesanan pelanggan

### 4. **Manajemen Pesanan**
- ✅ **Order User** (`orders_user.php`) - Pelanggan dapat melihat riwayat pesanan mereka
- ✅ **Order Admin** (`orders_admin.php`) - Admin dapat melihat semua pesanan yang masuk
- ✅ **Perubahan Status Pesanan** - Admin dapat mengubah status dari "Menunggu" menjadi "Dalam Pengiriman"

### 5. **Sistem Pengiriman**
- ✅ **Tracking Pengiriman** - Admin dapat melacak pesanan yang sedang dikirim
- ✅ **Konfirmasi Pengiriman** - Admin menandai pesanan sebagai "Selesai Dikirim"
- ✅ **Riwayat Pengiriman** - Sistem pencatatan lengkap pengiriman
- ✅ **Daftar Pesanan Kurir** - Interface khusus untuk kurir/pengantar

### 6. **Profil Pengguna (profile.php)**
- ✅ Manajemen data akun pengguna
- ✅ Fitur logout
- ✅ Akses ke riwayat pesanan pribadi

### 7. **Manajemen Data (dataManager.js)**
- ✅ Sistem penyimpanan data menggunakan **localStorage** (simulasi database)
- ✅ **26 produk sepatu** dari brand ternama:
  - Nike (4 produk)
  - Adidas (4 produk)
  - Puma (4 produk)
  - Converse (4 produk)
  - Vans (4 produk)
  - New Balance (4 produk)
  - Sketchers (4 produk)
- ✅ Fungsi deduct stok otomatis saat produk dibeli
- ✅ Update stok dan harga real-time
- ✅ Sistem ID pesanan otomatis (#001, #002, #003, dst)

---

## 📁 Struktur File Proyek

```
website sepatu/
├── index.php              # Halaman utama toko
├── admin-dashboard.php    # Panel admin untuk kelola produk
├── profile.php            # Profil & akun pengguna
├── orders.html            # Daftar pesanan
├── orders_admin.php       # Kelola pesanan - admin
├── orders_user.php        # Pesanan saya - user
├── delivery.html          # Tracking pengiriman
├── delivery_admin.html    # Dashboard pengiriman admin
├── delivery_user.html     # Pengiriman saya - user
├── proses_beli.php        # Proses checkout
├── koneksi.php            # Konfigurasi database MySQL
├── dataManager.js         # Manajemen data localStorage
├── brands.html            # Halaman brand sepatu
├── login.txt              # Referensi data login
└── register.txt           # Referensi data register
```

---

## 🎯 Workflow/Alur Sistem

### **Alur Pelanggan (User)**
```
1. Login/Register
   ↓
2. Lihat Produk (index.php)
   ↓
3. Beli Produk
   ↓
4. Input Alamat Pengiriman
   ↓
5. Pesanan Diproses
   ↓
6. Lihat Status Pesanan (orders_user.php)
   ↓
7. Tracking Pengiriman (delivery_user.html)
   ↓
8. Terima Barang
```

### **Alur Admin**
```
1. Login (role: admin)
   ↓
2. Dashboard Admin (admin-dashboard.php)
   ↓
3. Kelola Produk (Tambah/Update/Hapus)
   ↓
4. Kelola Order (orders_admin.php)
   ↓
5. Kirim Pesanan (delivery_admin.html)
   ↓
6. Lihat Riwayat Pengiriman
```

---

## 💾 Konfigurasi Database

### **File: koneksi.php**
```php
$host = "localhost";
$user = "root";
$pass = "";                    // Default XAMPP password kosong
$db   = "feet_shop_db";        // Nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);
```

### **Requirement:**
- **Database Server**: MySQL
- **Host**: localhost
- **Username**: root
- **Password**: (kosong - default XAMPP)
- **Database**: `feet_shop_db`

---

## 🚀 Cara Instalasi & Setup

### **Prasyarat:**
- XAMPP/LAMP/LEMP installed
- MySQL Server running
- Web Browser modern

### **Langkah-langkah:**

1. **Clone atau download repository**
   ```bash
   git clone https://github.com/keitopriss/Website-Seaptu.git
   cd Website-Seaptu
   ```

2. **Pindahkan ke folder htdocs/www**
   ```bash
   # Untuk XAMPP (Windows/Mac/Linux)
   cp -r Website-Seaptu /path/to/xampp/htdocs/
   
   # Atau untuk Linux (Apache)
   cp -r Website-Seaptu /var/www/html/
   ```

3. **Buat Database MySQL**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru dengan nama: `feet_shop_db`
   - Jalankan script SQL untuk membuat tabel (jika ada file .sql)

4. **Konfigurasi Database**
   - Edit file `website sepatu/koneksi.php`
   - Sesuaikan host, user, password, dan nama database

5. **Akses Website**
   ```
   http://localhost/Website-Seaptu/website%20sepatu/index.php
   ```

---

## 🎨 Desain & UI

- **Tema**: Dark Mode (background #121212, text #e0e0e0)
- **Aksen Warna**: Gold (#ffd700) untuk highlight
- **Layout**: Responsive dengan CSS Grid
- **Navigation**: Menu header dengan link berbeda untuk admin dan user

### **Palet Warna:**
- Background: `#121212`
- Header: `#1e1e1e`
- Text: `#e0e0e0`
- Accent: `#ffd700` (Gold)
- Success: `#28a745` (Green)
- Danger: `#dc3545` (Red)

---

## 👤 Akun Default

### **Admin Account:**
- Username: `admin`
- Password: (lihat di file `login.txt`)

### **User Account (Demo):**
- Username: `user`
- Password: (lihat di file `login.txt`)

*Note: Lihat file `login.txt` dan `register.txt` untuk detail akun lengkap*

---

## 🔐 Keamanan

⚠️ **Catatan Penting**: Proyek ini menggunakan direct query tanpa prepared statement. Untuk production, disarankan menggunakan:

- ✅ **Prepared Statements** dengan `mysqli_prepare()`
- ✅ **Input Validation & Sanitization** dengan `filter_var()`, `htmlspecialchars()`
- ✅ **Password Hashing** dengan `password_hash()` dan `password_verify()`
- ✅ **CSRF Protection** dengan token validation
- ✅ **SQL Injection Prevention** dengan parameterized queries
- ✅ **HTTPS** untuk enkripsi data
- ✅ **Rate Limiting** untuk login attempts
- ✅ **Session Security** dengan httponly & secure flags

---

## 📊 Database Schema (Contoh)

### **Tabel: products**
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    stock INT NOT NULL
);
```

### **Tabel: users**
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);
```

### **Tabel: orders**
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    address TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## 📝 Catatan Pengembangan

### **Fitur yang Sudah Diimplementasi:**
- ✅ Sistem login & register
- ✅ Dashboard admin
- ✅ Manajemen produk
- ✅ Sistem order
- ✅ Tracking pengiriman
- ✅ Profil pengguna

### **Saran Pengembangan Kedepannya:**
- 🔄 Implementasi payment gateway (Midtrans, PayPal)
- 📧 Email notification untuk pesanan
- 📊 Dashboard statistik penjualan
- 🔍 Advanced search & filter produk
- ⭐ Rating & review produk
- 🛒 Shopping cart system
- 📱 Mobile app version
- 🎯 Marketing campaign management

---

## 👨‍💻 Author

**keitopriss**

---

## 📄 Lisensi

Proyek ini bersifat open source dan bebas untuk digunakan dan dimodifikasi.

---

## 📞 Kontribusi & Support

Untuk melaporkan bug, memberikan saran, atau berkontribusi:
- Buka GitHub Issues
- Submit Pull Request
- Hubungi melalui email

---

## 🙏 Terima Kasih

Terima kasih telah menggunakan Website-Seaptu. Semoga proyek ini bermanfaat untuk pembelajaran dan pengembangan web application Anda!

**Happy Coding!** 🚀

/**
 * dataManager.js - Mengelola semua operasi localStorage (Database Simulasi).
 * File ini berisi semua logika manipulasi data dan memastikan pemanggilan
 * fungsi pembaruan DOM (loadOrders, loadDeliveryOrders) di file HTML yang relevan.
 * PASTIKAN file ini di-load SEBELUM skrip lain yang memanggilnya.
 */

// =========================================================================
// 0. INISIALISASI STOK PRODUK
// =========================================================================

function initializeProductStock() {
  const existingStock = localStorage.getItem("productStock");
  if (!existingStock) {
    const productStock = {
      "Sepatu Sneakers Casual (Nike)": { stock: 15, price: 500000 },
      "Sepatu Lari Sport (Nike)": { stock: 12, price: 750000 },
      "Sepatu Basket Pro (Nike)": { stock: 11, price: 1100000 },
      "Sepatu Casual Trendy (Nike)": { stock: 13, price: 650000 },
      "Sepatu Boots Kulit (Adidas)": { stock: 8, price: 1200000 },
      "Adidas Sneakers Casual": { stock: 10, price: 650000 },
      "Adidas Sepatu Lari": { stock: 12, price: 800000 },
      "Adidas Boots Hiking": { stock: 9, price: 1300000 },
      "Sandal Santai (Puma)": { stock: 20, price: 300000 },
      "Puma Sepatu Lari": { stock: 11, price: 800000 },
      "Puma Sepatu Casual": { stock: 14, price: 700000 },
      "Puma Sepatu Gym": { stock: 13, price: 600000 },
      "Sepatu Formal Hitam (Converse)": { stock: 10, price: 900000 },
      "Converse Chuck Taylor": { stock: 16, price: 750000 },
      "Converse Sepatu Kasual": { stock: 12, price: 650000 },
      "Converse Sepatu Anak": { stock: 15, price: 500000 },
      "Sepatu Anak Lucu (Vans)": { stock: 18, price: 400000 },
      "Vans Old Skool": { stock: 14, price: 700000 },
      "Vans Slip-On": { stock: 17, price: 650000 },
      "Vans Authentic": { stock: 13, price: 750000 },
      "Sepatu Gaya Retro Klasik (New Balance)": { stock: 14, price: 850000 },
      "New Balance Sepatu Lari Premium": { stock: 11, price: 950000 },
      "New Balance Sepatu Casual": { stock: 13, price: 750000 },
      "New Balance Sepatu Anak": { stock: 16, price: 600000 },
      "Sepatu Jalan Kaki Nyaman (Sketchers)": { stock: 16, price: 600000 },
      "Sketchers Slip-On Santai": { stock: 14, price: 650000 },
      "Sketchers Sepatu Lari": { stock: 12, price: 850000 },
      "Sketchers Sepatu Casual": { stock: 15, price: 700000 },
    };
    localStorage.setItem("productStock", JSON.stringify(productStock));
  }
}

// Initialize pada saat pertama kali load
initializeProductStock();

// Fungsi untuk mendapatkan stok produk
function getProductStock(productName) {
  const stock = JSON.parse(localStorage.getItem("productStock")) || {};
  return stock[productName] || { stock: 0, price: 0 };
}

// Fungsi untuk update stok produk (Admin only) - Digunakan di admin-dashboard.html
function updateProductStock(productName, newStock) {
  if (localStorage.getItem("userRole") !== "admin") {
    console.error("Hanya admin yang bisa update stok");
    return false;
  }

  const stock = JSON.parse(localStorage.getItem("productStock")) || {};
  if (stock[productName]) {
    stock[productName].stock = newStock;
    localStorage.setItem("productStock", JSON.stringify(stock));
    return true;
  }
  return false;
}

// Fungsi untuk kurangi stok produk (Sistem otomatis, tanpa pengecekan role) - Digunakan saat user beli
function deductProductStock(productName, quantity = 1) {
  const stock = JSON.parse(localStorage.getItem("productStock")) || {};
  if (stock[productName] && stock[productName].stock >= quantity) {
    stock[productName].stock -= quantity;
    localStorage.setItem("productStock", JSON.stringify(stock));
    return true;
  }
  return false;
}

// Fungsi untuk update harga produk (Admin only)
function updateProductPrice(productName, newPrice) {
  if (localStorage.getItem("userRole") !== "admin") {
    console.error("Hanya admin yang bisa update harga");
    return false;
  }

  const stock = JSON.parse(localStorage.getItem("productStock")) || {};
  if (stock[productName]) {
    stock[productName].price = newPrice;
    localStorage.setItem("productStock", JSON.stringify(stock));
    return true;
  }
  return false;
}

// =========================================================================
// 1. FUNGSI SUBMIT PESANAN (Digunakan oleh index.html)
// =========================================================================

/**
 * Menyimpan pesanan baru ke localStorage ('orders').
 * @param {string} product Produk yang dipesan.
 * @param {string} customer Nama pelanggan.
 * @param {string} address Alamat pengiriman.
 * @returns {string} ID pesanan yang baru dibuat (cth: '#004').
 */
function submitNewOrder(product, customer, address) {
  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  // Logika penghitungan ID unik yang presisi
  let maxId = 3; // Mulai dari 3 karena ada pesanan statis #001, #002, #003
  orders.forEach((order) => {
    const idNum = parseInt(order.id.replace("#", ""));
    if (!isNaN(idNum) && idNum > maxId) {
      maxId = idNum;
    }
  });
  const newOrderIdNumber = maxId + 1;
  const newOrderId = `#${String(newOrderIdNumber).padStart(3, "0")}`;

  const newOrder = {
    id: newOrderId,
    product: product,
    customer: customer,
    address: address,
    status: "Menunggu", // Status awal
    createdBy: localStorage.getItem("userEmail") || "user",
  };

  // Simpan pesanan baru ke localStorage
  orders.push(newOrder);
  localStorage.setItem("orders", JSON.stringify(orders));

  return newOrderId;
}

// =========================================================================
// 2. FUNGSI PENGATURAN PESANAN (Digunakan oleh orders.html)
// =========================================================================

/**
 * Memindahkan pesanan dari 'Orders' ke 'Delivery' dan mencatatnya dalam Riwayat.
 * @param {string} cleanId ID pesanan tanpa '#'.
 * @param {string} product Nama produk lengkap.
 * @param {string} customer Nama pelanggan.
 * @param {string} address Alamat pelanggan.
 * @param {boolean} isDynamic Menunjukkan apakah pesanan berasal dari localStorage ('orders').
 */
function deliverOrder(cleanId, product, customer, address, isDynamic) {
  const orderIdFull = `#${cleanId}`;

  if (
    !confirm(
      `Konfirmasi: Pesanan ${orderIdFull} untuk ${customer} akan segera diantar?`
    )
  ) {
    return;
  }

  // 1. Siapkan objek Pesanan Pengiriman
  const newDeliveryOrder = {
    id: orderIdFull,
    product: product,
    customer: customer,
    address: address,
    timestamp: new Date().toLocaleString("id-ID"), // Waktu Mulai Kirim
    status: "Dalam Pengiriman",
  };

  // 2. Tambahkan ke deliveryOrders (Daftar saat ini)
  let deliveryOrders = JSON.parse(localStorage.getItem("deliveryOrders")) || [];
  deliveryOrders.push(newDeliveryOrder);
  localStorage.setItem("deliveryOrders", JSON.stringify(deliveryOrders));

  // 3. Tambahkan ke deliveryHistory (Riwayat)
  let deliveryHistory =
    JSON.parse(localStorage.getItem("deliveryHistory")) || [];
  // Hapus jika sudah ada (untuk menghindari duplikasi jika pesanan statis di-deliver ulang)
  deliveryHistory = deliveryHistory.filter((item) => item.id !== orderIdFull);
  deliveryHistory.push(newDeliveryOrder);
  localStorage.setItem("deliveryHistory", JSON.stringify(deliveryHistory));

  // 4. Hapus dari orders (Daftar Menunggu) jika pesanan dinamis
  if (isDynamic) {
    let orders = JSON.parse(localStorage.getItem("orders")) || [];
    orders = orders.filter((order) => order.id !== orderIdFull);
    localStorage.setItem("orders", JSON.stringify(orders));
  }

  // 5. Perbarui Tampilan DOM (loadOrders harus ada di orders.html)
  alert(
    `Pesanan ${orderIdFull} siap diantar. Silakan cek halaman Pengantaran.`
  );
  if (typeof loadOrders === "function") {
    loadOrders();
  }
}

/**
 * Menghapus pesanan dari localStorage ('orders').
 * Fungsi ini digunakan untuk menghapus pesanan yang belum diantar.
 * @param {string} cleanId ID pesanan tanpa '#'.
 * @param {boolean} isDynamic Menunjukkan apakah pesanan berasal dari localStorage ('orders').
 */
function deleteOrder(cleanId, isDynamic) {
  const orderIdFull = `#${cleanId}`;

  if (
    !confirm(
      `Apakah Anda yakin ingin menghapus Pesanan ${orderIdFull}? (Data tidak akan masuk riwayat)`
    )
  ) {
    return;
  }

  if (isDynamic) {
    let orders = JSON.parse(localStorage.getItem("orders")) || [];
    orders = orders.filter((order) => order.id !== orderIdFull);
    localStorage.setItem("orders", JSON.stringify(orders));
  }

  alert(`Pesanan ${orderIdFull} berhasil dihapus.`);

  // Perbarui Tampilan DOM (loadOrders harus ada di orders.html)
  if (typeof loadOrders === "function") {
    loadOrders();
  }
}

/**
 * Menampilkan riwayat pengiriman (dalam bentuk alert sederhana).
 */ na;
function showDeliveryHistory() {
  const deliveryHistory =
    JSON.parse(localStorage.getItem("deliveryHistory")) || [];

  if (deliveryHistory.length === 0) {
    alert("Riwayat Pengiriman masih kosong.");
    return;
  }

  let historyText = "===== RIWAYAT PENGIRIMAN FEET SHOP =====\n";
  // Tampilkan yang terbaru dulu
  const reversedHistory = [...deliveryHistory].reverse();
  //

  reversedHistory.forEach((item, index) => {
    historyText += `\n[${deliveryHistory.length - index}] ID: ${
      item.id
    } (Status: ${item.status})\n`;
    historyText += `  Produk: ${item.product}\n`;
    historyText += `  Kepada: ${item.customer}\n`;
    historyText += `  Waktu Kirim: ${item.timestamp}\n`;
    if (item.completionTime) {
      historyText += `  Waktu Selesai: ${item.completionTime}\n`;
    }
    historyText += `--------------------------------------\n`;
  });

  alert(historyText);
}

// =========================================================================
// 3. FUNGSI PENGANTARAN (Digunakan oleh delivery.html)
// =========================================================================

/**
 * Menandai pesanan sebagai 'Selesai' di riwayat dan menghapusnya dari daftar Pengantaran.
 * @param {string} orderIdFull ID pesanan lengkap (cth: '#004').
 */
function completeDelivery(orderIdFull) {
  if (
    !confirm(`Konfirmasi: Pesanan ${orderIdFull} telah sampai dan selesai?`)
  ) {
    return;
  }

  // 1. Update status di Riwayat Pengiriman (deliveryHistory)
  const deliveryHistory =
    JSON.parse(localStorage.getItem("deliveryHistory")) || [];
  const historyIndex = deliveryHistory.findIndex(
    (item) => item.id === orderIdFull
  );

  if (historyIndex !== -1) {
    deliveryHistory[historyIndex].status = "Selesai Dikirim";
    deliveryHistory[historyIndex].completionTime = new Date().toLocaleString(
      "id-ID"
    );
    localStorage.setItem("deliveryHistory", JSON.stringify(deliveryHistory));
  }

  // 2. Hapus dari Daftar Pengantaran (deliveryOrders)
  let deliveryOrders = JSON.parse(localStorage.getItem("deliveryOrders")) || [];
  deliveryOrders = deliveryOrders.filter((item) => item.id !== orderIdFull);
  localStorage.setItem("deliveryOrders", JSON.stringify(deliveryOrders));

  // 3. Perbarui tampilan DOM (loadDeliveryOrders harus ada di delivery.html)
  alert(`Pesanan ${orderIdFull} telah Selesai Dikirim.`);
  if (typeof loadDeliveryOrders === "function") {
    loadDeliveryOrders();
  }
}

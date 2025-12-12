# 📱 AplikasiKeranjangku - Dokumentasi Lengkap

## 🎯 Ringkasan Proyek

**AplikasiKeranjangku** adalah aplikasi e-commerce lengkap dengan 3 role (Pelanggan, Kasir, Admin) yang dibangun dengan:

- **Backend**: PHP dengan PDO & MySQL
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Database**: MySQL (ERD sudah disiapkan)
- **API**: RESTful dengan sistem routing custom

---

## 📋 Struktur Folder

```
AplikasiKeranjangku/
├── .htaccess (routing)
├── index.php (landing page)
├── api/
│   ├── index.php (entry point API)
│   ├── config/
│   │   └── db.php (database connection)
│   ├── controllers/
│   │   ├── AuthController.php (login, register, profile)
│   │   ├── ProdukController.php (CRUD produk)
│   │   ├── KategoriController.php (CRUD kategori)
│   │   ├── KeranjangController.php (cart management)
│   │   ├── PesananController.php (order management)
│   │   ├── PenggunaController.php (user management - admin)
│   │   └── Paymentcontroller.php (payment processing)
│   ├── models/
│   │   ├── User.php (user queries)
│   │   ├── Produk.php (product queries)
│   │   ├── Kategori.php (category queries)
│   │   ├── Keranjang.php (cart queries)
│   │   └── Pesanan.php (order queries)
│   ├── middleware/
│   │   ├── AuthMiddleware.php (authentication)
│   │   └── RoleMiddleware.php (authorization & role check)
│   ├── helpers/
│   │   ├── Response.php (response formatting & helpers)
│   │   └── Router.php (route dispatcher)
│   └── routes/
│       └── api.php (route definitions)
│
├── public/
│   ├── login.html (halaman login)
│   ├── register.html (halaman register)
│   ├── dashboard.html (dashboard pelanggan)
│   ├── keranjang.html (shopping cart)
│   ├── css/
│   │   └── style.css (global styles & animations)
│   ├── js/
│   │   └── utils.js (API client, storage, utilities)
│   ├── customer/
│   │   ├── shop.html (product listing)
│   │   └── cart.html (alternative cart view)
│   └── img/ (product images)
│
├── admin/
│   ├── dashboard.html (admin dashboard)
│   ├── pos.html (POS untuk kasir)
│   ├── produk/
│   │   ├── index.html (product list)
│   │   ├── tambah.html (add product)
│   │   └── edit.html (edit product)
│   ├── kategori/
│   │   ├── index-kategori.html
│   │   ├── tambah.html
│   │   └── edit.html
│   ├── pesanan/
│   │   ├── index-pesanan.html
│   │   ├── tambah.html
│   │   └── detail.html
│   ├── pengguna/
│   │   ├── index-pengguna.html
│   │   ├── tambah.html
│   │   └── edit.html
│   └── laporan/
│       └── laporan.html
│
└── database/
    └── keranjangku_db.sql (database backup)
```

---

## 🔐 API Routes & Permissions

### Authentication Routes

```
POST   /api/auth/register           - Register user (public)
POST   /api/auth/login              - Login (public)
GET    /api/auth/logout             - Logout (authenticated)
GET    /api/auth/me                 - Get current user (authenticated)
POST   /api/auth/update-profile     - Update profile (authenticated)
POST   /api/auth/change-password    - Change password (authenticated)
```

### Kategori Routes

```
GET    /api/kategori                - Get all (public)
GET    /api/kategori/{id}           - Get by ID (public)
POST   /api/kategori                - Create (admin only)
PUT    /api/kategori/{id}           - Update (admin only)
DELETE /api/kategori/{id}           - Delete (admin only)
```

### Produk Routes

```
GET    /api/produk                  - Get all (public)
GET    /api/produk/{id}             - Get by ID (public)
GET    /api/produk/kategori/{id}    - Get by category (public)
GET    /api/produk/search/{keyword} - Search (public)
POST   /api/produk                  - Create (admin only)
PUT    /api/produk/{id}             - Update (admin only)
DELETE /api/produk/{id}             - Delete (admin only)
```

### Keranjang Routes

```
GET    /api/keranjang               - Get cart (pelanggan only)
POST   /api/keranjang/add           - Add item (pelanggan only)
PUT    /api/keranjang/item/{id}     - Update qty (pelanggan only)
DELETE /api/keranjang/item/{id}     - Remove item (pelanggan only)
DELETE /api/keranjang/clear         - Clear cart (pelanggan only)
```

### Pesanan Routes

```
GET    /api/pesanan                 - Get all (admin, kasir)
GET    /api/pesanan/my-orders       - My orders (pelanggan)
GET    /api/pesanan/{id}            - Get by ID (owner or admin/kasir)
GET    /api/pesanan/status/{status} - Get by status (admin, kasir)
POST   /api/pesanan/checkout        - Checkout (pelanggan)
POST   /api/pesanan/{id}/confirm-payment - Confirm (kasir, admin)
POST   /api/pesanan/{id}/complete   - Complete (kasir, admin)
POST   /api/pesanan/{id}/cancel     - Cancel (owner or admin)
PUT    /api/pesanan/{id}/status     - Update status (admin)
```

### Pengguna Routes (Admin Only)

```
GET    /api/pengguna                - Get all users
GET    /api/pengguna/{id}           - Get by ID
GET    /api/pengguna/role/{role}    - Get by role
POST   /api/pengguna                - Create user
PUT    /api/pengguna/{id}           - Update user
DELETE /api/pengguna/{id}           - Delete user
```

### Payment Routes

```
GET    /api/payment/pending         - Get pending payments (kasir, admin)
GET    /api/payment/processing      - Get processing (kasir, admin)
POST   /api/payment/{id}/process    - Process payment (kasir, admin)
POST   /api/payment/{id}/complete   - Complete payment (kasir, admin)
GET    /api/payment/history         - Payment history (admin)
```

---

## 🎨 Features & Fitur

### Untuk Pelanggan

✅ Register & Login  
✅ Melihat daftar produk dengan filter kategori  
✅ Search produk  
✅ Menambah/mengubah/menghapus item di keranjang  
✅ Checkout → Pemesanan  
✅ Melihat riwayat pesanan  
✅ Profil management

### Untuk Kasir

✅ Melihat pesanan dengan status Menunggu/Diproses  
✅ Mengonfirmasi pembayaran pesanan  
✅ Memproses pesanan → status Selesai  
✅ POS (Point of Sale) mode

### Untuk Admin

✅ Dashboard dengan statistik  
✅ CRUD Produk  
✅ CRUD Kategori  
✅ Manajemen Pengguna (Kasir, Pelanggan)  
✅ Melihat semua pesanan  
✅ Laporan  
✅ Verifikasi pembayaran

---

## 🔑 Key Classes & Methods

### API Service (utils.js)

```javascript
API.register(data); // Register user
API.login(email, password); // Login
API.logout(); // Logout
API.getProduk(); // Get products
API.addToCart(id, qty); // Add to cart
API.checkout(data); // Checkout
API.getMyOrders(); // Get my orders
API.confirmPayment(id); // Confirm payment (kasir)
```

### Storage Service (utils.js)

```javascript
Storage.setUser(user); // Save user to localStorage
Storage.getUser(); // Get current user
Storage.isLoggedIn(); // Check login status
Storage.setCart(cart); // Save cart
Storage.removeUser(); // Logout (clear storage)
```

### Auth Service (utils.js)

```javascript
Auth.checkLogin(); // Redirect if not logged in
Auth.requireRole(roles); // Check role authorization
Auth.isRole(roles); // Check role
Auth.logout(); // Logout & redirect
Auth.getUser(); // Get current user
```

### Models

```php
User::create($data)             // Create new user
User::getById($id)              // Get user
User::getAll($role)             // Get all users by role

Produk::create($data)           // Create product
Produk::getAll()                // Get all products
Produk::search($keyword)        // Search products
Produk::reduceStock($id, $qty)  // Reduce stock

Keranjang::addItem($id_user, $id_produk, $qty)
Keranjang::getWithItems($id_user)
Keranjang::clear($id_user)

Pesanan::create($id_user, $data)
Pesanan::getByUserId($id_user)
Pesanan::confirmPayment($id, $id_kasir)
Pesanan::complete($id)
```

---

## 🚀 Setup & Installation

### 1. Database Setup

```sql
-- Buat database
CREATE DATABASE keranjangku_db;

-- Import tabel dari ERD Anda:
-- users (id_user, nama, email, password, role, created_at)
-- kategori (id_kategori, nama_kategori)
-- produk (id_produk, id_kategori, nama_produk, deskripsi, harga, stok, gambar)
-- keranjang (id_keranjang, id_user, dibuat_pada)
-- keranjang_item (id_item, id_keranjang, id_produk, qty)
-- pesanan (id_pesanan, id_user, id_kasir, tanggal_pesan, total, status, metode_pembayaran, alamat_pengiriman, catatan)
```

### 2. Folder Permissions

```bash
# Beri write permission untuk upload images
chmod 755 /public/img
chmod 755 /api/uploads  # jika diperlukan
```

### 3. Test API

```bash
# Test login
curl -X POST http://localhost/AplikasiKeranjangku/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Get products
curl http://localhost/AplikasiKeranjangku/api/produk

# Add to cart
curl -X POST http://localhost/AplikasiKeranjangku/api/keranjang/add \
  -H "Content-Type: application/json" \
  -d '{"id_produk":1,"qty":2}'
```

---

## 🎯 Workflow Aplikasi

### Customer Journey

1. Register/Login → `/public/login.html`
2. Browse produk → `/public/customer/shop.html`
3. Add to cart → API call
4. View cart → `/public/keranjang.html`
5. Checkout → Create order
6. View orders → `/public/dashboard.html`

### Admin/Kasir Journey

1. Login → `/public/login.html` → redirect ke `/admin/dashboard.html`
2. View orders → Monitor status
3. Konfirmasi pembayaran → Update order status
4. Complete order → Mark as done

---

## 🎨 Design Features

✨ **Responsive Design**

- Mobile-first approach
- Tested on 480px, 768px, 1200px viewports
- Flexible grid layouts

🎭 **Animations**

- Smooth transitions (0.3s)
- Fade-in effects
- Hover states
- Loading spinners

🎨 **Color Scheme**

- Primary: #667eea (Purple)
- Secondary: #764ba2 (Dark Purple)
- Success: #10b981 (Green)
- Danger: #ef4444 (Red)
- Warning: #f59e0b (Amber)

---

## 🔒 Security Features

✅ Password hashing dengan PASSWORD_BCRYPT  
✅ Session-based authentication  
✅ Role-based access control (RBAC)  
✅ Input validation & sanitization  
✅ SQL prepared statements (prevent SQL injection)  
✅ CORS headers  
✅ Security headers (.htaccess)

---

## 📱 Browser Compatibility

- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Android)

---

## ⚡ Performance Tips

1. **Caching**: Implementasikan Redis untuk session caching
2. **API Pagination**: Tambahkan limit/offset untuk large data
3. **Image Optimization**: Compress images sebelum upload
4. **Database Indexing**: Add indexes pada frequently queried columns
5. **Lazy Loading**: Untuk product images di infinite scroll

---

## 🐛 Troubleshooting

### API routes tidak bekerja

- Check `.htaccess` file
- Enable mod_rewrite di Apache
- Pastikan session sudah di-start

### Cart data hilang

- Check localStorage di browser console
- Verify API response status

### Image tidak muncul

- Check `/public/img` folder permissions
- Verify file paths dalam database

---

## 📝 TODO - Future Enhancements

- [ ] Email notifications untuk order confirmation
- [ ] Payment gateway integration (Midtrans, Stripe)
- [ ] SMS notifications via Twilio
- [ ] Advanced analytics dashboard
- [ ] Export orders to PDF/Excel
- [ ] Shipping integration
- [ ] Product reviews & ratings
- [ ] Wishlist feature
- [ ] Multi-currency support
- [ ] Admin approval workflow

---

## 👨‍💻 Development Notes

### Menambah endpoint baru

1. Buat method di Controller
2. Tambahkan route di `routes/api.php`
3. Implement di frontend via `utils.js`

### Menambah halaman baru

1. Buat HTML file
2. Include `utils.js` & `style.css`
3. Check authentication via `Auth.checkLogin()`
4. Use API methods untuk fetch data

### Database modifications

1. Update tabel structure
2. Update Model methods accordingly
3. Update validation di Controller

---

## 📞 Support & Questions

Untuk pertanyaan atau bug reports, silakan check:

- Database schema di attachment ERD
- Controller logic untuk business rules
- API Response format di `Response.php`

**Happy Coding! 🚀**

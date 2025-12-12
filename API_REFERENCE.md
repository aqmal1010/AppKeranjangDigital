# 📚 API REFERENCE DOCUMENTATION

## AplikasiKeranjangku v1.0

---

## BASE URL

```
http://localhost/AplikasiKeranjangku/api
```

## RESPONSE FORMAT

### Success Response

```json
{
  "status": "success",
  "message": "Operation berhasil",
  "data": {
    /* ... */
  }
}
```

### Error Response

```json
{
  "status": "error",
  "message": "Error message",
  "data": null
}
```

---

## 🔐 AUTHENTICATION ENDPOINTS

### 1. Register

```
POST /auth/register
Content-Type: application/json

{
  "nama": "Nama User",
  "email": "user@example.com",
  "password": "password123"
}

Response (201):
{
  "status": "success",
  "message": "User berhasil didaftarkan",
  "data": {
    "id_user": 1,
    "nama": "Nama User",
    "email": "user@example.com",
    "role": "pelanggan"
  }
}
```

### 2. Login

```
POST /auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}

Response (200):
{
  "status": "success",
  "message": "Login berhasil",
  "data": {
    "id_user": 1,
    "nama": "Nama User",
    "email": "user@example.com",
    "role": "pelanggan"
  }
}
```

### 3. Get Current User

```
GET /auth/me
Authorization: Session required

Response (200):
{
  "status": "success",
  "message": "User data",
  "data": {
    "id_user": 1,
    "nama": "Nama User",
    "email": "user@example.com",
    "role": "pelanggan"
  }
}
```

### 4. Update Profile

```
PUT /auth/profile
Authorization: Required
Content-Type: application/json

{
  "nama": "Nama Baru",
  "email": "newemail@example.com"
}

Response (200):
{
  "status": "success",
  "message": "Profil berhasil diupdate",
  "data": { /* updated user */ }
}
```

### 5. Change Password

```
POST /auth/change-password
Authorization: Required
Content-Type: application/json

{
  "password_lama": "oldpassword",
  "password_baru": "newpassword123"
}

Response (200):
{
  "status": "success",
  "message": "Password berhasil diubah",
  "data": null
}
```

### 6. Logout

```
POST /auth/logout
Authorization: Required

Response (200):
{
  "status": "success",
  "message": "Logout berhasil",
  "data": null
}
```

---

## 📦 CATEGORY ENDPOINTS

### 1. Get All Categories

```
GET /kategori
Public endpoint

Response (200):
{
  "status": "success",
  "data": [
    {
      "id_kategori": 1,
      "nama_kategori": "Electronics"
    },
    ...
  ]
}
```

### 2. Get Category by ID

```
GET /kategori/:id
Public endpoint

Response (200):
{
  "status": "success",
  "data": {
    "id_kategori": 1,
    "nama_kategori": "Electronics"
  }
}
```

### 3. Create Category

```
POST /kategori
Authorization: Admin only
Content-Type: application/json

{
  "nama_kategori": "New Category"
}

Response (201):
{
  "status": "success",
  "message": "Kategori berhasil ditambah",
  "data": { /* new category */ }
}
```

### 4. Update Category

```
PUT /kategori/:id
Authorization: Admin only
Content-Type: application/json

{
  "nama_kategori": "Updated Name"
}

Response (200):
{
  "status": "success",
  "message": "Kategori berhasil diupdate",
  "data": { /* updated category */ }
}
```

### 5. Delete Category

```
DELETE /kategori/:id
Authorization: Admin only

Response (200):
{
  "status": "success",
  "message": "Kategori berhasil dihapus",
  "data": null
}
```

---

## 🛍️ PRODUCT ENDPOINTS

### 1. Get All Products

```
GET /produk
Public endpoint

Response (200):
{
  "status": "success",
  "data": [
    {
      "id_produk": 1,
      "nama_produk": "Product 1",
      "harga": 50000,
      "stok": 100,
      "deskripsi": "Description",
      "gambar": "path/to/image.jpg",
      "kategori": {
        "id_kategori": 1,
        "nama_kategori": "Electronics"
      }
    },
    ...
  ]
}
```

### 2. Get Product by ID

```
GET /produk/:id
Public endpoint

Response (200):
{
  "status": "success",
  "data": { /* product object */ }
}
```

### 3. Get Products by Category

```
GET /produk/kategori/:id
Public endpoint

Response (200):
{
  "status": "success",
  "data": [ /* products of category */ ]
}
```

### 4. Search Products

```
GET /produk/search?q=keyword
Public endpoint

Response (200):
{
  "status": "success",
  "data": [ /* filtered products */ ]
}
```

### 5. Create Product

```
POST /produk
Authorization: Admin only
Content-Type: application/json

{
  "id_kategori": 1,
  "nama_produk": "New Product",
  "deskripsi": "Description",
  "harga": 100000,
  "stok": 50,
  "gambar": "product.jpg"
}

Response (201):
{
  "status": "success",
  "message": "Produk berhasil ditambah",
  "data": { /* new product */ }
}
```

### 6. Update Product

```
PUT /produk/:id
Authorization: Admin only
Content-Type: application/json

{
  "nama_produk": "Updated Name",
  "harga": 120000,
  "stok": 75
}

Response (200):
{
  "status": "success",
  "message": "Produk berhasil diupdate",
  "data": { /* updated product */ }
}
```

### 7. Delete Product

```
DELETE /produk/:id
Authorization: Admin only

Response (200):
{
  "status": "success",
  "message": "Produk berhasil dihapus",
  "data": null
}
```

---

## 🛒 CART ENDPOINTS

### 1. Get Cart

```
GET /keranjang
Authorization: Customer only

Response (200):
{
  "status": "success",
  "data": {
    "id_keranjang": 1,
    "id_user": 1,
    "items": [
      {
        "id_item": 1,
        "id_produk": 1,
        "nama_produk": "Product",
        "harga": 50000,
        "qty": 2,
        "subtotal": 100000
      }
    ],
    "total_price": 100000,
    "total_items": 2
  }
}
```

### 2. Add Item to Cart

```
POST /keranjang/add
Authorization: Customer only
Content-Type: application/json

{
  "id_produk": 1,
  "qty": 2
}

Response (201):
{
  "status": "success",
  "message": "Produk ditambah ke keranjang",
  "data": { /* updated cart */ }
}
```

### 3. Update Item Quantity

```
PUT /keranjang/item/:id_item
Authorization: Customer only
Content-Type: application/json

{
  "qty": 3
}

Response (200):
{
  "status": "success",
  "message": "Kuantitas diupdate",
  "data": { /* updated cart */ }
}
```

### 4. Remove Item from Cart

```
DELETE /keranjang/item/:id_item
Authorization: Customer only

Response (200):
{
  "status": "success",
  "message": "Item dihapus dari keranjang",
  "data": { /* updated cart */ }
}
```

### 5. Clear Cart

```
DELETE /keranjang/clear
Authorization: Customer only

Response (200):
{
  "status": "success",
  "message": "Keranjang dikosongkan",
  "data": null
}
```

---

## 📋 ORDER ENDPOINTS

### 1. Checkout (Create Order)

```
POST /pesanan/checkout
Authorization: Customer only
Content-Type: application/json

{
  "metode_pembayaran": "Transfer",
  "alamat_pengiriman": "Jl. Raya No. 123",
  "catatan": "Catatan untuk pesanan"
}

Response (201):
{
  "status": "success",
  "message": "Pesanan berhasil dibuat",
  "data": {
    "id_pesanan": 1,
    "tanggal_pesan": "2025-01-20",
    "total": 100000,
    "status": "Menunggu"
  }
}
```

### 2. Get My Orders

```
GET /pesanan/my-orders
Authorization: Customer only

Response (200):
{
  "status": "success",
  "data": [
    {
      "id_pesanan": 1,
      "tanggal_pesan": "2025-01-20",
      "total": 100000,
      "status": "Menunggu",
      "metode_pembayaran": "Transfer"
    },
    ...
  ]
}
```

### 3. Get All Orders

```
GET /pesanan
Authorization: Admin/Kasir only
Query params:
  - status: Menunggu|Diproses|Selesai|Batal
  - user_id: filter by user

Response (200):
{
  "status": "success",
  "data": [ /* all orders */ ]
}
```

### 4. Get Order Details

```
GET /pesanan/:id
Authorization: Admin/Kasir/Owner
Admin bisa lihat semua, customer hanya pesanan sendiri

Response (200):
{
  "status": "success",
  "data": {
    "id_pesanan": 1,
    "customer": {
      "id_user": 1,
      "nama": "Customer Name"
    },
    "items": [ /* order items */ ],
    "total": 100000,
    "status": "Menunggu",
    "alamat_pengiriman": "Jl. Raya No. 123",
    "catatan": "..."
  }
}
```

### 5. Confirm Payment

```
POST /pesanan/:id/confirm-payment
Authorization: Kasir/Admin
Content-Type: application/json

Response (200):
{
  "status": "success",
  "message": "Pembayaran dikonfirmasi",
  "data": { /* updated order */ }
}
```

### 6. Complete Order

```
POST /pesanan/:id/complete
Authorization: Kasir/Admin

Response (200):
{
  "status": "success",
  "message": "Pesanan selesai",
  "data": { /* updated order */ }
}
```

### 7. Cancel Order

```
POST /pesanan/:id/cancel
Authorization: Customer (hanya status Menunggu) / Admin

Response (200):
{
  "status": "success",
  "message": "Pesanan dibatalkan",
  "data": { /* cancelled order */ }
}
```

### 8. Update Order Status

```
PUT /pesanan/:id/status
Authorization: Admin only
Content-Type: application/json

{
  "status": "Diproses"
}

Status options: Menunggu, Diproses, Selesai, Batal

Response (200):
{
  "status": "success",
  "message": "Status pesanan diupdate",
  "data": { /* updated order */ }
}
```

---

## 👤 USER MANAGEMENT ENDPOINTS

### 1. Get All Users

```
GET /pengguna
Authorization: Admin only

Response (200):
{
  "status": "success",
  "data": [ /* all users */ ]
}
```

### 2. Get Users by Role

```
GET /pengguna/role/:role
Authorization: Admin only
Role: pelanggan|kasir|admin

Response (200):
{
  "status": "success",
  "data": [ /* filtered users */ ]
}
```

### 3. Get User by ID

```
GET /pengguna/:id
Authorization: Admin only

Response (200):
{
  "status": "success",
  "data": { /* user object */ }
}
```

### 4. Create User

```
POST /pengguna
Authorization: Admin only
Content-Type: application/json

{
  "nama": "New User",
  "email": "user@example.com",
  "password": "password123",
  "role": "kasir"
}

Response (201):
{
  "status": "success",
  "message": "User berhasil dibuat",
  "data": { /* new user */ }
}
```

### 5. Update User

```
PUT /pengguna/:id
Authorization: Admin only
Content-Type: application/json

{
  "nama": "Updated Name",
  "role": "admin"
}

Response (200):
{
  "status": "success",
  "message": "User berhasil diupdate",
  "data": { /* updated user */ }
}
```

### 6. Delete User

```
DELETE /pengguna/:id
Authorization: Admin only

Response (200):
{
  "status": "success",
  "message": "User berhasil dihapus",
  "data": null
}
```

---

## 💳 PAYMENT ENDPOINTS

### 1. Get Pending Payments

```
GET /payment/pending
Authorization: Kasir/Admin

Response (200):
{
  "status": "success",
  "data": [ /* pending orders */ ]
}
```

### 2. Process Payment

```
POST /payment/:id_pesanan/process
Authorization: Kasir/Admin

Response (200):
{
  "status": "success",
  "message": "Pembayaran diproses",
  "data": { /* updated order */ }
}
```

### 3. Complete Payment

```
POST /payment/:id_pesanan/complete
Authorization: Kasir/Admin

Response (200):
{
  "status": "success",
  "message": "Pembayaran selesai",
  "data": { /* completed order */ }
}
```

---

## 🔒 AUTHENTICATION & AUTHORIZATION

### Role-Based Access Control

| Endpoint                          | Pelanggan | Kasir | Admin |
| --------------------------------- | --------- | ----- | ----- |
| POST /auth/register               | ✅        | ✅    | ✅    |
| POST /auth/login                  | ✅        | ✅    | ✅    |
| GET /auth/me                      | ✅        | ✅    | ✅    |
| PUT /auth/profile                 | ✅        | ✅    | ✅    |
| GET /kategori                     | ✅        | ✅    | ✅    |
| POST /kategori                    | ❌        | ❌    | ✅    |
| GET /produk                       | ✅        | ✅    | ✅    |
| POST /produk                      | ❌        | ❌    | ✅    |
| GET /keranjang                    | ✅        | ❌    | ❌    |
| POST /keranjang/add               | ✅        | ❌    | ❌    |
| POST /pesanan/checkout            | ✅        | ❌    | ❌    |
| GET /pesanan                      | ❌        | ✅    | ✅    |
| POST /pesanan/:id/confirm-payment | ❌        | ✅    | ✅    |
| POST /pesanan/:id/complete        | ❌        | ✅    | ✅    |
| GET /pengguna                     | ❌        | ❌    | ✅    |
| POST /pengguna                    | ❌        | ❌    | ✅    |

---

## ⚠️ ERROR CODES

| Code | Message      | Cause                            |
| ---- | ------------ | -------------------------------- |
| 400  | Bad Request  | Invalid input/parameters         |
| 401  | Unauthorized | Not logged in                    |
| 403  | Forbidden    | Insufficient permissions         |
| 404  | Not Found    | Resource tidak ditemukan         |
| 409  | Conflict     | Data already exists (email, etc) |
| 500  | Server Error | Internal server error            |

---

## 💡 EXAMPLE REQUESTS

### cURL

```bash
# Login
curl -X POST http://localhost/AplikasiKeranjangku/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@keranjangku.com","password":"password123"}'

# Get Products
curl http://localhost/AplikasiKeranjangku/api/produk

# Add to Cart
curl -X POST http://localhost/AplikasiKeranjangku/api/keranjang/add \
  -H "Content-Type: application/json" \
  -d '{"id_produk":1,"qty":2}'
```

### JavaScript (Fetch)

```javascript
// Login
const response = await fetch(
  "http://localhost/AplikasiKeranjangku/api/auth/login",
  {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      email: "admin@keranjangku.com",
      password: "password123",
    }),
    credentials: "include",
  }
);
const data = await response.json();
```

### JavaScript (Using utils.js)

```javascript
// Login
const result = await API.login("admin@keranjangku.com", "password123");

// Get Products
const products = await API.getProduk();

// Add to Cart
await API.addToCart(productId, quantity);

// Checkout
await API.checkout(paymentMethod, address, notes);
```

---

## 📝 NOTES

- All timestamps are in format: `YYYY-MM-DD HH:MM:SS`
- Currency dalam IDR (Rupiah)
- Status order: Menunggu, Diproses, Selesai, Batal
- Session automatically managed by middleware
- CORS enabled untuk semua origins
- Pagination support dengan query params (optional)

---

**Last Updated:** 2025-01-20
**API Version:** 1.0
**Status:** Production Ready ✓

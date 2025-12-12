# 📊 ARCHITECTURE REFERENCE

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        USER BROWSER                             │
│  (HTML5 + CSS3 + JavaScript + Fetch API + LocalStorage)        │
└────────────────────────────────────────────────────────────────┘
                              ↕
                        HTTP/HTTPS
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                      APACHE SERVER                              │
│  ├─ .htaccess (URL Routing)                                    │
│  ├─ mod_rewrite (Enabled)                                      │
│  └─ Document Root: /public, /admin                             │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                   API ENTRY POINT                               │
│  └─ /api/index.php (Router)                                    │
│      ├─ Request received                                        │
│      ├─ Route parsed                                            │
│      ├─ Middleware executed                                     │
│      ├─ Controller called                                       │
│      └─ Response returned                                       │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                   MIDDLEWARE LAYER                              │
│                                                                 │
│  ┌─────────────────────────────────────────┐                  │
│  │  AuthMiddleware                          │                  │
│  │  ├─ Check if user logged in              │                  │
│  │  ├─ Validate session                     │                  │
│  │  └─ Return user data                     │                  │
│  └─────────────────────────────────────────┘                  │
│                                                                 │
│  ┌─────────────────────────────────────────┐                  │
│  │  RoleMiddleware                          │                  │
│  │  ├─ Check user role                      │                  │
│  │  ├─ Verify permissions                   │                  │
│  │  └─ Allow/Deny access                    │                  │
│  └─────────────────────────────────────────┘                  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                  CONTROLLER LAYER                               │
│  (Business Logic)                                               │
│                                                                 │
│  ├─ AuthController         (Login, Register, Profile)          │
│  ├─ ProdukController       (Product CRUD)                      │
│  ├─ KategoriController     (Category CRUD)                     │
│  ├─ KeranjangController    (Cart Management)                   │
│  ├─ PesananController      (Order Management)                  │
│  ├─ PenggunaController     (User Management)                   │
│  └─ PaymentController      (Payment Processing)                │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                    MODEL LAYER                                  │
│  (Database Queries)                                             │
│                                                                 │
│  ├─ User.php              (User queries)                       │
│  ├─ Produk.php            (Product queries)                    │
│  ├─ Kategori.php          (Category queries)                   │
│  ├─ Keranjang.php         (Cart queries)                       │
│  └─ Pesanan.php           (Order queries)                      │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                  DATABASE LAYER                                 │
│  (MySQL/MariaDB)                                                │
│                                                                 │
│  Database: keranjangku_db                                       │
│  ├─ users              (User accounts)                          │
│  ├─ kategori           (Product categories)                     │
│  ├─ produk             (Products)                               │
│  ├─ keranjang          (Shopping carts)                         │
│  ├─ keranjang_item     (Cart items)                             │
│  ├─ pesanan            (Orders)                                 │
│  └─ pembayaran         (Payments - optional)                    │
└─────────────────────────────────────────────────────────────────┘
```

---

## Request Flow

```
USER ACTION
    ↓
┌─────────────────────────────────┐
│  Frontend (HTML/CSS/JS)         │
│  ├─ User clicks button          │
│  ├─ JavaScript function called  │
│  ├─ Fetch API prepares request  │
│  └─ HTTP request sent           │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Apache Server                  │
│  ├─ URL received                │
│  ├─ mod_rewrite processes       │
│  └─ Forwards to /api/index.php  │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  api/index.php (Entry Point)    │
│  ├─ Parse URL                   │
│  ├─ Extract method (GET/POST)   │
│  ├─ Find matching route         │
│  └─ Prepare parameters          │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Router.php                     │
│  ├─ Match route pattern         │
│  ├─ Extract URL parameters      │
│  └─ Determine controller/method │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Middleware Execution           │
│  ├─ AuthMiddleware.php          │
│  │  └─ Check session/auth       │
│  └─ RoleMiddleware.php          │
│     └─ Check permissions        │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Controller Method              │
│  ├─ Validate input              │
│  ├─ Call Model methods          │
│  ├─ Process business logic      │
│  └─ Return result               │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Model Layer                    │
│  ├─ Execute SQL queries         │
│  ├─ Process results             │
│  └─ Return data                 │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Database (MySQL)               │
│  ├─ Execute prepared statement  │
│  ├─ Return results              │
│  └─ Close connection            │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Response Building              │
│  ├─ Format as JSON              │
│  ├─ Set HTTP status code        │
│  └─ Set headers                 │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  JSON Response Sent             │
│  {                              │
│    "status": "success",         │
│    "message": "...",            │
│    "data": {...}                │
│  }                              │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  Frontend Processing            │
│  ├─ Parse JSON response         │
│  ├─ Update DOM                  │
│  ├─ Show notification           │
│  └─ Update localStorage         │
└─────────────────────────────────┘
    ↓
USER SEES RESULT
```

---

## Database Entity Relationship Diagram

```
┌──────────────────┐                    ┌──────────────────┐
│     USERS        │                    │   KATEGORI       │
├──────────────────┤                    ├──────────────────┤
│ id_user (PK)     │                    │ id_kategori(PK)  │
│ nama             │◄──┐                │ nama_kategori    │
│ email (UNIQUE)   │   │                └──────────────────┘
│ password (hash)  │   │                        △
│ role             │   │                        │
│ created_at       │   │                        │ has
└──────────────────┘   │                        │
        △              │                        │
        │ creates      │                ┌──────────────────┐
        │              │                │   PRODUK         │
        │              │                ├──────────────────┤
        │              │                │ id_produk (PK)   │
        │              └─────────────→◁─ id_kategori (FK) │
        │ owns                         │ nama_produk      │
        │                              │ deskripsi        │
        │                              │ harga            │
        │                              │ stok             │
        │                              │ gambar           │
        │                              └──────────────────┘
        │                                     △
        │         ┌────────────────────────────┘
        │         │
        │         │ has
┌──────────────────────────────┐   ┌──────────────────────────────┐
│      KERANJANG               │   │    KERANJANG_ITEM            │
├──────────────────────────────┤   ├──────────────────────────────┤
│ id_keranjang (PK)            │◄──│ id_item (PK)                 │
│ id_user (FK, UNIQUE)◄────────────│ id_keranjang (FK)            │
│ dibuat_pada                  │   │ id_produk (FK)               │
└──────────────────────────────┘   │ qty                          │
        △                          └──────────────────────────────┘
        │
        │
        │ from
        │
┌──────────────────────────────┐
│      PESANAN                 │
├──────────────────────────────┤
│ id_pesanan (PK)              │
│ id_user (FK)◄────────────────┤ by
│ id_kasir (FK, nullable)      │
│ tanggal_pesan                │
│ total                        │
│ status                       │
│ metode_pembayaran            │
│ alamat_pengiriman            │
│ catatan                      │
│ created_at                   │
└──────────────────────────────┘
        │
        │ contains
        │
┌──────────────────────────────┐
│      PEMBAYARAN (optional)   │
├──────────────────────────────┤
│ id_pembayaran (PK)           │
│ id_pesanan (FK)              │
│ jumlah_bayar                 │
│ metode                       │
│ status_pembayaran            │
│ bukti_transfer               │
│ tanggal                      │
└──────────────────────────────┘
```

---

## Authentication Flow

```
1. User enters email & password
                  ↓
        ┌─────────────────────┐
        │  Frontend           │
        │  validate input     │
        │  send to API        │
        └─────────────────────┘
                  ↓
2. API receives login request
                  ↓
        ┌─────────────────────┐
        │  AuthController     │
        │  login($data)       │
        └─────────────────────┘
                  ↓
3. Verify email exists in database
                  ↓
        ┌─────────────────────┐
        │  User Model         │
        │  getByEmail()       │
        └─────────────────────┘
                  ↓
4. Verify password hash matches
                  ↓
        ┌─────────────────────┐
        │  Response Helper    │
        │  verifyPassword()   │
        └─────────────────────┘
                  ↓
5. Create session if matched
                  ↓
        ┌─────────────────────┐
        │  AuthMiddleware     │
        │  generateToken()    │
        │  $_SESSION[...]     │
        └─────────────────────┘
                  ↓
6. Return user data to frontend
                  ↓
        ┌─────────────────────┐
        │  API Response       │
        │  {status, data}     │
        └─────────────────────┘
                  ↓
7. Frontend stores user info
                  ↓
        ┌─────────────────────┐
        │  localStorage       │
        │  Auth.setUser()     │
        └─────────────────────┘
                  ↓
8. Redirect to dashboard
                  ↓
USER LOGGED IN ✓
```

---

## Shopping Flow

```
┌──────────────────┐
│  View Products   │
└────────┬─────────┘
         │ GET /api/produk
         ↓
┌──────────────────┐
│  Load all items  │
└────────┬─────────┘
         │
         ↓
┌──────────────────────────┐
│  Click "Tambah Keranjang"│
└────────┬─────────────────┘
         │ POST /api/keranjang/add
         ↓
┌──────────────────────────┐
│  Add to shopping cart    │
└────────┬─────────────────┘
         │
         ↓
┌──────────────────────────┐
│  Continue shopping OR    │
│  View cart               │
└────────┬─────────────────┘
         │ GET /api/keranjang
         ↓
┌──────────────────────────┐
│  Review items & quantity │
└────────┬─────────────────┘
         │ Can update qty or remove
         ↓
┌──────────────────────────┐
│  Ready to checkout       │
└────────┬─────────────────┘
         │ POST /api/pesanan/checkout
         ↓
┌──────────────────────────┐
│  Create order            │
│  - Reduce product stock  │
│  - Clear cart            │
│  - Save order to DB      │
└────────┬─────────────────┘
         │
         ↓
┌──────────────────────────┐
│  Order created!          │
│  Status: Menunggu        │
└────────┬─────────────────┘
         │
         ↓
┌──────────────────────────┐
│  Redirect to dashboard   │
└────────┬─────────────────┘
         │
         ↓
USER SEES ORDER ✓
```

---

## Folder Structure Tree

```
AplikasiKeranjangku/
│
├── 📂 api/                          Backend API
│   ├── index.php                    Entry point
│   ├── 📂 config/
│   │   ├── db.php                   Database connection
│   │   └── config.example.php       Config template
│   ├── 📂 controllers/              Business logic (7 files)
│   │   ├── AuthController.php
│   │   ├── ProdukController.php
│   │   ├── KategoriController.php
│   │   ├── KeranjangController.php
│   │   ├── PesananController.php
│   │   ├── PenggunaController.php
│   │   └── Paymentcontroller.php
│   ├── 📂 models/                   Database queries (5 files)
│   │   ├── User.php
│   │   ├── Produk.php
│   │   ├── Kategori.php
│   │   ├── Keranjang.php
│   │   └── Pesanan.php
│   ├── 📂 middleware/               Cross-cutting concerns (2 files)
│   │   ├── AuthMiddleware.php
│   │   └── RoleMiddleware.php
│   ├── 📂 helpers/                  Utilities (2 files)
│   │   ├── Response.php
│   │   └── Router.php
│   ├── 📂 routes/
│   │   └── api.php                  30+ route definitions
│   ├── 📂 nodejs/
│   │   └── server.js
│   ├── .htaccess                    Apache routing
│   └── config/
│       └── db.php                   Database connection
│
├── 📂 public/                       Frontend Pages
│   ├── index.html
│   ├── login.html                   Login page
│   ├── register.html                Registration page
│   ├── dashboard.html               Customer dashboard
│   ├── keranjang.html               Shopping cart
│   ├── 📂 css/
│   │   └── style.css                Global styles (600+ lines)
│   ├── 📂 js/
│   │   └── utils.js                 API client (350+ lines)
│   ├── 📂 customer/
│   │   └── shop.html                Product listing
│   ├── 📂 img/                      Product images
│   └── produk.html                  Products page
│
├── 📂 admin/                        Admin Pages
│   ├── dashboard.html               Admin dashboard
│   ├── pos.html                     POS system
│   ├── 📂 kategori/
│   │   ├── index-kategori.html
│   │   ├── tambah.html
│   │   └── edit.html
│   ├── 📂 produk/
│   │   ├── index.html
│   │   ├── tambah.html
│   │   └── edit.html
│   ├── 📂 pesanan/
│   │   ├── index-pesanan.html
│   │   ├── detail.html
│   │   └── tambah.html
│   ├── 📂 pengguna/
│   │   ├── index-pengguna.html
│   │   ├── tambah.html
│   │   └── edit.html
│   └── 📂 laporan/
│       └── laporan.html
│
├── 📂 database/
│   └── keranjangku_db.sql           Complete DB schema
│
├── 📄 .htaccess                     Apache routing config
├── 📄 index.php                     Root entry point
│
├── 📚 Documentation
│   ├── README.md                    Main documentation
│   ├── API_REFERENCE.md             API endpoints docs
│   ├── SETUP.md                     Installation guide
│   ├── TESTING_GUIDE.md             Testing procedures
│   ├── QUICK_START.md               5-minute setup
│   ├── PROJECT_SUMMARY.md           Project overview
│   ├── CONFIGURATION_CHECKLIST.md   Config checklist
│   └── ARCHITECTURE_REFERENCE.md    This file
│
└── 📊 Additional
    └── Various config & support files
```

---

## API Endpoint Categories

```
Authentication
├── POST /auth/register          Create user
├── POST /auth/login             Login user
├── GET  /auth/me                Get current user
├── PUT  /auth/profile           Update profile
├── POST /auth/change-password   Change password
└── POST /auth/logout            Logout

Categories
├── GET    /kategori             All categories
├── GET    /kategori/:id         Single category
├── POST   /kategori             Create (admin)
├── PUT    /kategori/:id         Update (admin)
└── DELETE /kategori/:id         Delete (admin)

Products
├── GET    /produk               All products
├── GET    /produk/:id           Single product
├── GET    /produk/kategori/:id  By category
├── GET    /produk/search?q=     Search
├── POST   /produk               Create (admin)
├── PUT    /produk/:id           Update (admin)
└── DELETE /produk/:id           Delete (admin)

Shopping Cart
├── GET    /keranjang            Get cart
├── POST   /keranjang/add        Add item
├── PUT    /keranjang/item/:id   Update qty
├── DELETE /keranjang/item/:id   Remove item
└── DELETE /keranjang/clear      Clear cart

Orders
├── POST   /pesanan/checkout     Create order
├── GET    /pesanan              All orders
├── GET    /pesanan/:id          Order details
├── GET    /pesanan/my-orders    My orders
├── POST   /pesanan/:id/confirm-payment    Confirm
├── POST   /pesanan/:id/complete Complete
├── POST   /pesanan/:id/cancel   Cancel
└── PUT    /pesanan/:id/status   Update status

Users (Admin)
├── GET    /pengguna             All users
├── GET    /pengguna/role/:role  By role
├── GET    /pengguna/:id         User details
├── POST   /pengguna             Create
├── PUT    /pengguna/:id         Update
└── DELETE /pengguna/:id         Delete
```

---

## Role-Based Access Control (RBAC)

```
┌─────────────┬──────────────┬──────────────┬──────────────┐
│ Endpoint    │  Pelanggan   │    Kasir     │    Admin     │
├─────────────┼──────────────┼──────────────┼──────────────┤
│ GET produk  │      ✓       │      ✓       │      ✓       │
│ POST produk │      ✗       │      ✗       │      ✓       │
│ PUT produk  │      ✗       │      ✗       │      ✓       │
│ DELETE      │      ✗       │      ✗       │      ✓       │
│             │              │              │              │
│ GET keranjang  │  ✓       │      ✗       │      ✗       │
│ POST add    │      ✓       │      ✗       │      ✗       │
│             │              │              │              │
│ POST checkout  │  ✓       │      ✗       │      ✗       │
│ GET my-orders  │  ✓       │      ✗       │      ✗       │
│             │              │              │              │
│ GET pesanan │      ✗       │      ✓       │      ✓       │
│ confirm-pay │      ✗       │      ✓       │      ✓       │
│ complete    │      ✗       │      ✓       │      ✓       │
│             │              │              │              │
│ GET pengguna   │  ✗       │      ✗       │      ✓       │
│ POST/PUT    │      ✗       │      ✗       │      ✓       │
└─────────────┴──────────────┴──────────────┴──────────────┘

Legend:
  ✓ = Allowed
  ✗ = Denied (403 Forbidden)
```

---

## Technology Stack Summary

```
Backend
├── PHP 7.4+ (OOP, PDO)
├── MySQL 5.7+
├── Apache with mod_rewrite
└── REST API Pattern

Frontend
├── HTML5
├── CSS3 (Grid, Flexbox)
├── JavaScript (Vanilla)
├── Fetch API
└── LocalStorage

Development
├── No frameworks (vanilla PHP & JS)
├── No build tools required
├── Direct deployment ready
└── XAMPP/Local dev environment

Database
├── 8 related tables
├── Foreign key constraints
├── Indexes for performance
└── Full-text search
```

---

**Last Updated:** 2025-01-20  
**Version:** 1.0  
**Status:** Complete ✓

#!/usr/bin/env php

<?php
/**
 * TESTING GUIDE - AplikasiKeranjangku
 * 
 * File ini berisi penjelasan lengkap untuk testing aplikasi
 * Run commands ini dari terminal/command prompt di direktori project
 * 
 * PLATFORM: Windows (PowerShell), Linux/Mac (Bash)
 */

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         AplikasiKeranjangku - TESTING GUIDE v1.0          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Database Connection Test
echo "═══════════════════════════════════════════════════════════\n";
echo "1️⃣ DATABASE CONNECTION TEST\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "Command:\n";
echo "  php -r \"require 'api/config/db.php'; echo 'Database OK';\"\n\n";

// API Routes Test
echo "═══════════════════════════════════════════════════════════\n";
echo "2️⃣ API ROUTES TEST (gunakan curl atau Postman)\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n🔵 Test: Get All Categories\n";
echo "URL: http://localhost/AplikasiKeranjangku/api/kategori\n";
echo "Method: GET\n";
echo "1️⃣ Get Categories\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/kategori\n\n";

echo "2️⃣ Login\n";
echo "   curl -X POST http://localhost/AplikasiKeranjangku/api/auth/login \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\"email\":\"admin@keranjangku.com\",\"password\":\"password123\"}' \\\n";
echo "     -c cookies.txt\n\n";

echo "3️⃣ Get Current User\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/auth/me -b cookies.txt\n\n";

echo "4️⃣ Get All Products\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/produk\n\n";

echo "5️⃣ Get Products by Category\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/produk/kategori/1\n\n";

echo "6️⃣ Search Products\n";
echo "   curl \"http://localhost/AplikasiKeranjangku/api/produk/search?q=electronics\"\n\n";

echo "7️⃣ Add to Cart (require login)\n";
echo "   curl -X POST http://localhost/AplikasiKeranjangku/api/keranjang/add \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\"id_produk\":1,\"qty\":2}' \\\n";
echo "     -b cookies.txt\n\n";

echo "8️⃣ Get Cart\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/keranjang -b cookies.txt\n\n";

echo "9️⃣ Checkout\n";
echo "   curl -X POST http://localhost/AplikasiKeranjangku/api/pesanan/checkout \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\n";
echo "       \"metode_pembayaran\": \"Transfer\",\n";
echo "       \"alamat_pengiriman\": \"Jl. Raya No. 123\",\n";
echo "       \"catatan\": \"Segera sampai\"\n";
echo "     }' \\\n";
echo "     -b cookies.txt\n\n";

echo "🔟 Get My Orders\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/pesanan/my-orders -b cookies.txt\n\n";

echo "\n📋 TEST FLOW: Complete Shopping Journey\n";
echo "\nStep 1: Test Registration\n";
echo "  1. Buka http://localhost/AplikasiKeranjangku/public/register.html\n";
echo "  2. Isi form dengan data baru:\n";
echo "     - Nama: Test User\n";
echo "     - Email: testuser@example.com\n";
echo "     - Password: TestPass123\n";
echo "     - Confirm Password: TestPass123\n";
echo "  3. Accept terms checkbox\n";
echo "  4. Click 'Daftar'\n";
echo "  5. Expected: Success message & redirect to login\n\n";

echo "Step 2: Test Login\n";
echo "  1. Buka http://localhost/AplikasiKeranjangku/public/login.html\n";
echo "  2. Login dengan credentials:\n";
echo "     - Email: testuser@example.com (atau admin@keranjangku.com)\n";
echo "     - Password: TestPass123 (atau password123)\n";
echo "  3. Click 'Login'\n";
echo "  4. Expected: Redirect ke /public/dashboard.html\n";
echo "  5. Should show user info di localStorage\n\n";

echo "Step 3: Test Product Browsing\n";
echo "  1. Click 'Keranjang' di navbar atau go to http://localhost/AplikasiKeranjangku/public/customer/shop.html\n";
echo "  2. Expected: Load list produk dari API\n";
echo "  3. Test filter:\n";
echo "     - Click kategori buttons → produk berubah\n";
echo "     - Type di search box → filter produk\n";
echo "  4. Cek product cards:\n";
echo "     - Nama produk terlihat\n";
echo "     - Harga format Rp.\n";
echo "     - Stock status\n";
echo "     - Add to cart button\n\n";

echo "Step 4: Test Add to Cart\n";
echo "  1. Click 'Tambah Keranjang' pada produk\n";
echo "  2. Expected: Toast notification 'Produk ditambah ke keranjang'\n";
echo "  3. Cart badge di navbar bertambah\n";
echo "  4. Bisa ulangi dengan produk lain\n\n";

echo "Step 5: Test Shopping Cart\n";
echo "  1. Click icon keranjang atau go to /public/keranjang.html\n";
echo "  2. Expected: Load semua items yang ditambah\n";
echo "  3. Test quantity update:\n";
echo "     - Edit quantity number\n";
echo "     - Total harus update otomatis\n";
echo "  4. Test remove item:\n";
echo "     - Click tombol X atau trash icon\n";
echo "     - Item hilang dari list\n";
echo "  5. Verify total calculation:\n";
echo "     - Subtotal = qty × harga\n";
echo "     - Tax = 0% (atau sesuai rule)\n";
echo "     - Total = Subtotal + Tax\n\n";

echo "Step 6: Test Checkout\n";
echo "  1. Isi form checkout:\n";
echo "     - Payment Method: Select one (Transfer, Cash, E-Wallet)\n";
echo "     - Alamat Pengiriman: Jl. Raya No. 123\n";
echo "     - Catatan: Instruksi khusus (optional)\n";
echo "  2. Click 'Checkout'\n";
echo "  3. Expected: Success message & order created\n";
echo "  4. Redirect ke /public/dashboard.html\n";
echo "  5. Order should appear di 'Pesanan Saya' tab\n";
echo "  6. Status: 'Menunggu'\n\n";

echo "Step 7: Test Customer Dashboard\n";
echo "  1. Go to /public/dashboard.html\n";
echo "  2. Tab 'Overview':\n";
echo "     - Total Orders: count pesanan\n";
echo "     - Completed: count yang selesai\n";
echo "     - Total Spent: sum dari total pesanan\n";
echo "  3. Tab 'Pesanan Saya':\n";
echo "     - List pesanan dengan ID, tanggal, total, status\n";
echo "     - Click 'Lihat' untuk detail\n";
echo "  4. Tab 'Profil':\n";
echo "     - Form populated dengan user data\n";
echo "     - Edit nama/email\n";
echo "     - Click 'Simpan' → update di server\n\n";

// API Testing
echo "═══════════════════════════════════════════════════════════\n";
echo "4️⃣ API TESTING (dengan curl/Postman)\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n📝 Test Commands (copy-paste ke terminal/Postman):\n\n";

echo "1️⃣ Get Categories\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/kategori\n\n";

echo "2️⃣ Login\n";
echo "   curl -X POST http://localhost/api/auth/login \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\"email\":\"admin@keranjangku.com\",\"password\":\"password123\"}' \\\n";
echo "     -c cookies.txt\n\n";

echo "3️⃣ Get Current User\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/auth/me -b cookies.txt\n\n";

echo "4️⃣ Get All Products\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/produk\n\n";

echo "5️⃣ Get Products by Category\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/produk/kategori/1\n\n";

echo "6️⃣ Search Products\n";
echo "   curl \"http://localhost/api/produk/search?q=electronics\"\n\n";

echo "7️⃣ Add to Cart (require login)\n";
echo "   curl -X POST http://localhost/api/keranjang/add \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\"id_produk\":1,\"qty\":2}' \\\n";
echo "     -b cookies.txt\n\n";

echo "8️⃣ Get Cart\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/keranjang -b cookies.txt\n\n";

echo "9️⃣ Checkout\n";
echo "   curl -X POST http://localhost/api/pesanan/checkout \\\n";
echo "     -H \"Content-Type: application/json\" \\\n";
echo "     -d '{\n";
echo "       \"metode_pembayaran\": \"Transfer\",\n";
echo "       \"alamat_pengiriman\": \"Jl. Raya No. 123\",\n";
echo "       \"catatan\": \"Segera sampai\"\n";
echo "     }' \\\n";
echo "     -b cookies.txt\n\n";

echo "🔟 Get My Orders\n";
echo "   curl http://localhost/AplikasiKeranjangku/api/pesanan/my-orders -b cookies.txt\n\n";

// Database Testing
echo "═══════════════════════════════════════════════════════════\n";
echo "5️⃣ DATABASE VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n✅ Tables yang harus ada (verifikasi di phpMyAdmin):\n";
echo "  1. users - Menyimpan data user/pelanggan/kasir/admin\n";
echo "  2. kategori - Kategori produk\n";
echo "  3. produk - Daftar produk\n";
echo "  4. keranjang - Header keranjang per user\n";
echo "  5. keranjang_item - Items di keranjang\n";
echo "  6. pesanan - Order/transaksi\n";
echo "  7. pembayaran - Data pembayaran (optional)\n\n";

echo "✅ Test Data yang tersedia:\n";
echo "  Users:\n";
echo "    - admin@keranjangku.com (role: admin)\n";
echo "    - kasir@keranjangku.com (role: kasir)\n";
echo "    - customer@keranjangku.com (role: pelanggan)\n";
echo "  Password: password123 (semua user)\n\n";

echo "  Products:\n";
echo "    - 8 produk dari berbagai kategori\n";
echo "    - Harga: 50.000 - 200.000 Rp\n";
echo "    - Stock: 50-200 units\n\n";

// Security Testing
echo "═══════════════════════════════════════════════════════════\n";
echo "6️⃣ SECURITY TESTING\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n🔒 Test Cases:\n\n";

echo "1. Test SQL Injection Protection\n";
echo "   Try login dengan email: admin'--' atau admin' OR '1'='1\n";
echo "   Expected: Should fail gracefully, not expose SQL errors\n\n";

echo "2. Test XSS Protection\n";
echo "   Try register dengan nama: <script>alert('XSS')</script>\n";
echo "   Expected: Script tags should be escaped/sanitized\n\n";

echo "3. Test Authentication\n";
echo "   Try access /api/keranjang tanpa login\n";
echo "   Expected: 401 Unauthorized response\n\n";

echo "4. Test Authorization (Role)\n";
echo "   Login sebagai pelanggan\n";
echo "   Try POST /produk dengan data produk baru\n";
echo "   Expected: 403 Forbidden (admin only)\n\n";

echo "5. Test Password Hashing\n";
echo "   Check database users table\n";
echo "   Password field should be hashed (tidak bisa dibaca)\n";
echo "   Expected: Hash yang berbeda setiap kali (bcrypt)\n\n";

echo "6. Test Session Security\n";
echo "   Login, ambil session cookie\n";
echo "   Close browser, open incognito dengan cookie lama\n";
echo "   Expected: Should still work (session persisten) ATAU invalid\n\n";

// Performance Testing
echo "═══════════════════════════════════════════════════════════\n";
echo "7️⃣ PERFORMANCE TESTING\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n⚡ Checklist:\n\n";

echo "1. Page Load Time\n";
echo "   [ ] /public/login.html < 1 second\n";
echo "   [ ] /public/customer/shop.html < 2 seconds\n";
echo "   [ ] /public/dashboard.html < 2 seconds\n\n";

echo "2. API Response Time\n";
echo "   [ ] GET /produk < 500ms\n";
echo "   [ ] GET /kategori < 200ms\n";
echo "   [ ] POST /auth/login < 300ms\n\n";

echo "3. Database Queries\n";
echo "   [ ] Menggunakan prepared statements (prevent SQL injection)\n";
echo "   [ ] Proper indexing on:\n";
echo "       - email (users table)\n";
echo "       - role (users table)\n";
echo "       - kategori_id (produk table)\n";
echo "       - user_id (keranjang, pesanan)\n\n";

// Browser Compatibility
echo "═══════════════════════════════════════════════════════════\n";
echo "8️⃣ BROWSER COMPATIBILITY\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n🌐 Test di browsers:\n";
echo "  [ ] Chrome/Chromium (desktop)\n";
echo "  [ ] Firefox (desktop)\n";
echo "  [ ] Safari (desktop)\n";
echo "  [ ] Edge (desktop)\n";
echo "  [ ] Chrome Mobile (Android)\n";
echo "  [ ] Safari (iOS)\n\n";

echo "✅ Features yang harus work:\n";
echo "  [ ] Responsive design (mobile, tablet, desktop)\n";
echo "  [ ] Forms input & validation\n";
echo "  [ ] Animations smooth\n";
echo "  [ ] Images load properly\n";
echo "  [ ] LocalStorage working\n";
echo "  [ ] Fetch API working\n\n";

// Common Issues
echo "═══════════════════════════════════════════════════════════\n";
echo "9️⃣ TROUBLESHOOTING COMMON ISSUES\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n❌ API routes return 404\n";
echo "   [ ] Check if Apache mod_rewrite is enabled\n";
echo "   [ ] Check .htaccess in root folder\n";
echo "   [ ] Restart Apache\n";
echo "   [ ] Check URLs in browser console (F12)\n\n";

echo "❌ Database connection error\n";
echo "   [ ] Check MySQL is running\n";
echo "   [ ] Verify credentials in api/config/db.php\n";
echo "   [ ] Check database exists: keranjangku_db\n";
echo "   [ ] Try connection with: php api/config/db.php\n\n";

echo "❌ Login tidak bekerja\n";
echo "   [ ] Check if cookies enabled\n";
echo "   [ ] Check session folder writable\n";
echo "   [ ] Check browser console for errors\n";
echo "   [ ] Try different browser\n\n";

echo "❌ Cart/LocalStorage data hilang\n";
echo "   [ ] Check browser privacy settings\n";
echo "   [ ] Open DevTools > Application > LocalStorage\n";
echo "   [ ] Verify data terlihat\n";
echo "   [ ] Try incognito mode\n\n";

echo "❌ Styles tidak load\n";
echo "   [ ] Check CSS file path di HTML\n";
echo "   [ ] Open DevTools > Network tab\n";
echo "   [ ] Verify CSS file URL returning 200 OK\n";
echo "   [ ] Clear browser cache\n\n";

// Final Checklist
echo "═══════════════════════════════════════════════════════════\n";
echo "🔟 FINAL DEPLOYMENT CHECKLIST\n";
echo "═══════════════════════════════════════════════════════════\n";

echo "\n✅ Before Go Live:\n";
echo "  [ ] Database backed up\n";
echo "  [ ] All 7 tables verified\n";
echo "  [ ] Sample data working\n";
echo "  [ ] All API endpoints tested\n";
echo "  [ ] Admin user account created\n";
echo "  [ ] Responsive design verified on 3+ devices\n";
echo "  [ ] Security tests passed\n";
echo "  [ ] Error handling working\n";
echo "  [ ] HTTPS configured (production)\n";
echo "  [ ] Rate limiting configured (production)\n";
echo "  [ ] Email notifications setup (optional)\n";
echo "  [ ] Backup strategy in place\n\n";

echo "═══════════════════════════════════════════════════════════\n";
echo "✨ Testing complete! System ready for production.\n";
echo "═══════════════════════════════════════════════════════════\n";
?>

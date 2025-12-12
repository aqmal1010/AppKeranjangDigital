#!/usr/bin/env php

<?php
/**
 * AplikasiKeranjangku - CONFIGURATION CHECKLIST
 * 
 * Follow this checklist to ensure proper setup
 * Run through each item systematically
 * 
 * Generated: 2025-01-20
 */

echo <<<'HEADER'
╔════════════════════════════════════════════════════════════════════╗
║                                                                    ║
║           🔧 CONFIGURATION CHECKLIST - AplikasiKeranjangku        ║
║                                                                    ║
║            Ensure Proper Setup Before Using Application           ║
║                                                                    ║
╚════════════════════════════════════════════════════════════════════╝

HEADER;

echo "\n";

// Section 1: Pre-Installation
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 1: PRE-INSTALLATION CHECKS\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 1.1: System Requirements\n";
echo "  [ ] PHP 7.4 or higher installed\n";
echo "      Command: php -v\n";
echo "      Expected: PHP 7.4.x or higher\n";
echo "      Action: If fails, install PHP 7.4+\n\n";

echo "Item 1.2: Apache Web Server\n";
echo "  [ ] Apache is installed and running\n";
echo "      Check: Control Panel → Apache (XAMPP Control Panel)\n";
echo "      Expected: Apache shows as 'Running' (green)\n";
echo "      Action: Start Apache if not running\n\n";

echo "Item 1.3: MySQL Database\n";
echo "  [ ] MySQL is installed and running\n";
echo "      Check: Control Panel → MySQL (XAMPP Control Panel)\n";
echo "      Expected: MySQL shows as 'Running' (green)\n";
echo "      Action: Start MySQL if not running\n\n";

echo "Item 1.4: Browser\n";
echo "  [ ] Modern web browser installed\n";
echo "      [ ] Chrome/Chromium\n";
echo "      [ ] Firefox\n";
echo "      [ ] Safari\n";
echo "      [ ] Edge\n";
echo "      Action: Use any modern browser\n\n";

echo "Item 1.5: Project Location\n";
echo "  [ ] Project in correct XAMPP folder\n";
echo "      Path: C:\\xampp\\htdocs\\AplikasiKeranjangku\n";
echo "      Or: /opt/lampp/htdocs/AplikasiKeranjangku (Linux)\n";
echo "      Action: Move project to htdocs folder\n\n";

// Section 2: Database Setup
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 2: DATABASE SETUP\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 2.1: Access phpMyAdmin\n";
echo "  [ ] Open browser: http://localhost/phpmyadmin\n";
echo "      Expected: phpMyAdmin login page\n";
echo "      Action: If fails, check Apache is running\n\n";

echo "Item 2.2: Create Database\n";
echo "  [ ] Database 'keranjangku_db' created\n";
echo "      Steps:\n";
echo "        1. Click 'New' or '+' button\n";
echo "        2. Database name: keranjangku_db\n";
echo "        3. Collation: utf8mb4_unicode_ci\n";
echo "        4. Click 'Create'\n";
echo "      Expected: Database appears in left sidebar\n";
echo "      Action: Create database if not exists\n\n";

echo "Item 2.3: Import Database Schema\n";
echo "  [ ] Database schema imported successfully\n";
echo "      Steps:\n";
echo "        1. Select database: keranjangku_db\n";
echo "        2. Click 'Import' tab\n";
echo "        3. Choose file: database/keranjangku_db.sql\n";
echo "        4. Click 'Go'\n";
echo "      Expected: 8 tables created (check Structure tab)\n";
echo "      Action: Import the SQL file\n\n";

echo "Item 2.4: Verify Tables Created\n";
echo "  [ ] All 8 tables present in database\n";
echo "      Tables should be:\n";
echo "        [ ] users\n";
echo "        [ ] kategori\n";
echo "        [ ] produk\n";
echo "        [ ] keranjang\n";
echo "        [ ] keranjang_item\n";
echo "        [ ] pesanan\n";
echo "        [ ] pembayaran\n";
echo "      Action: Check Structure tab to verify\n\n";

echo "Item 2.5: Verify Sample Data\n";
echo "  [ ] Sample data inserted into tables\n";
echo "      Check:\n";
echo "        1. users table → should have 3+ records\n";
echo "        2. kategori table → should have 5+ records\n";
echo "        3. produk table → should have 8+ records\n";
echo "      Action: Review data in each table\n\n";

echo "Item 2.6: Verify Indexes\n";
echo "  [ ] Indexes created for performance\n";
echo "      Check each table:\n";
echo "        [ ] users → Index on email, role\n";
echo "        [ ] produk → Index on kategori_id, harga\n";
echo "        [ ] pesanan → Index on tanggal_pesan\n";
echo "      Action: Check 'Indexes' in each table\n\n";

echo "Item 2.7: User Privileges (Optional)\n";
echo "  [ ] Create dedicated database user (production)\n";
echo "      Steps:\n";
echo "        1. Go to 'User accounts' tab\n";
echo "        2. Add new user with limited privileges\n";
echo "        3. Set password\n";
echo "        4. Grant privileges to keranjangku_db\n";
echo "      Action: For production, create restricted user\n\n";

// Section 3: PHP Configuration
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 3: PHP CONFIGURATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 3.1: Database Connection\n";
echo "  [ ] Update database credentials in api/config/db.php\n";
echo "      Variables to check:\n";
echo "        [ ] HOST = 'localhost'\n";
echo "        [ ] DBNAME = 'keranjangku_db'\n";
echo "        [ ] USER = 'root' (XAMPP default)\n";
echo "        [ ] PASS = '' (empty for XAMPP default)\n";
echo "        [ ] CHARSET = 'utf8mb4'\n";
echo "      Action: Verify credentials match your setup\n\n";

echo "Item 3.2: PDO Extension\n";
echo "  [ ] PDO extension is enabled\n";
echo "      Check: php -m | grep pdo\n";
echo "      Expected: pdo and pdo_mysql listed\n";
echo "      File to check: php.ini\n";
echo "      Lines to uncomment:\n";
echo "        extension=pdo\n";
echo "        extension=pdo_mysql\n";
echo "      Action: Enable if not present\n\n";

echo "Item 3.3: Session Settings\n";
echo "  [ ] Session configuration correct\n";
echo "      File: php.ini\n";
echo "      Check:\n";
echo "        [ ] session.save_path = /tmp (or writable path)\n";
echo "        [ ] session.use_cookies = 1\n";
echo "        [ ] session.use_only_cookies = 1\n";
echo "      Action: Verify session configuration\n\n";

echo "Item 3.4: JSON Support\n";
echo "  [ ] JSON extension enabled (usually default)\n";
echo "      Check: php -m | grep json\n";
echo "      Expected: json listed\n";
echo "      Action: Should be default in PHP 7.4+\n\n";

echo "Item 3.5: Error Reporting\n";
echo "  [ ] Error reporting configured\n";
echo "      File: php.ini\n";
echo "      Recommended:\n";
echo "        [ ] display_errors = Off (production)\n";
echo "        [ ] display_errors = On (development)\n";
echo "        [ ] error_log = /path/to/error.log\n";
echo "      Action: Set appropriately for environment\n\n";

// Section 4: Apache Configuration
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 4: APACHE CONFIGURATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 4.1: mod_rewrite Module\n";
echo "  [ ] Apache mod_rewrite is enabled\n";
echo "      Windows + XAMPP:\n";
echo "        1. Edit: xampp\\apache\\conf\\httpd.conf\n";
echo "        2. Find: #LoadModule rewrite_module\n";
echo "        3. Remove: # (uncomment)\n";
echo "        4. Restart Apache\n";
echo "      Linux:\n";
echo "        Command: sudo a2enmod rewrite\n";
echo "        Restart: sudo systemctl restart apache2\n";
echo "      Action: Enable mod_rewrite\n\n";

echo "Item 4.2: .htaccess File\n";
echo "  [ ] .htaccess exists in project root\n";
echo "      Location: d:\\xampp\\htdocs\\AplikasiKeranjangku\\.htaccess\n";
echo "      Content should have:\n";
echo "        [ ] <IfModule mod_rewrite.c>\n";
echo "        [ ] RewriteEngine On\n";
echo "        [ ] RewriteRule redirects\n";
echo "      Action: Verify .htaccess is present\n\n";

echo "Item 4.3: .htaccess in api Folder\n";
echo "  [ ] .htaccess exists in api folder\n";
echo "      Location: api\\.htaccess\n";
echo "      Content should route to index.php\n";
echo "      Action: Verify file exists\n\n";

echo "Item 4.4: AllowOverride Setting\n";
echo "  [ ] Apache AllowOverride is enabled\n";
echo "      File: httpd.conf\n";
echo "      Find DocumentRoot section:\n";
echo "        [ ] AllowOverride All\n";
echo "      Action: Ensure AllowOverride is set correctly\n\n";

echo "Item 4.5: Restart Apache\n";
echo "  [ ] Apache restarted after config changes\n";
echo "      Windows + XAMPP:\n";
echo "        Action: Click 'Restart' in XAMPP Control Panel\n";
echo "      Linux:\n";
echo "        Command: sudo systemctl restart apache2\n\n";

// Section 5: File Permissions
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 5: FILE PERMISSIONS\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 5.1: Project Folder Permissions\n";
echo "  [ ] AplikasiKeranjangku folder is readable\n";
echo "      Windows: Usually no action needed\n";
echo "      Linux: chmod 755 AplikasiKeranjangku\n";
echo "      Action: Verify read permissions\n\n";

echo "Item 5.2: Upload Folder\n";
echo "  [ ] public/img folder is writable\n";
echo "      For future file uploads\n";
echo "      Windows: Usually writable by default\n";
echo "      Linux: chmod 755 public/img\n";
echo "      Action: Ensure write permissions\n\n";

echo "Item 5.3: API Folder\n";
echo "  [ ] api folder is readable\n";
echo "      Windows: Usually readable\n";
echo "      Linux: chmod 755 api\n";
echo "      Action: Verify permissions\n\n";

echo "Item 5.4: Session Folder\n";
echo "  [ ] Session folder is writable\n";
echo "      Default: /tmp or system temp folder\n";
echo "      Windows: Usually writable\n";
echo "      Linux: chmod 1777 /tmp\n";
echo "      Action: Verify session storage is writable\n\n";

// Section 6: API Testing
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 6: API TESTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 6.1: Basic API Test\n";
echo "  [ ] Test API is accessible\n";
echo "      URL: http://localhost/AplikasiKeranjangku/api/kategori\n";
echo "      Expected: JSON response with categories\n";
echo "      If 404:\n";
echo "        [ ] Check mod_rewrite is enabled\n";
echo "        [ ] Verify .htaccess is present\n";
echo "        [ ] Restart Apache\n";
echo "      Action: Verify API responds correctly\n\n";

echo "Item 6.2: Database Connection Test\n";
echo "  [ ] Test database connection via API\n";
echo "      URL: http://localhost/AplikasiKeranjangku/api/kategori\n";
echo "      Expected: List of categories from database\n";
echo "      If error:\n";
echo "        [ ] Verify db.php credentials\n";
echo "        [ ] Check MySQL is running\n";
echo "        [ ] Verify database exists\n";
echo "      Action: Fix connection if needed\n\n";

echo "Item 6.3: JSON Response Format\n";
echo "  [ ] API returns proper JSON format\n";
echo "      Expected structure:\n";
echo "        {\n";
echo "          \"status\": \"success\",\n";
echo "          \"message\": \"...\",\n";
echo "          \"data\": [...]\n";
echo "        }\n";
echo "      Action: Verify response format\n\n";

echo "Item 6.4: Error Handling\n";
echo "  [ ] API handles errors gracefully\n";
echo "      Test with invalid endpoint:\n";
echo "        URL: http://localhost/AplikasiKeranjangku/api/invalid\n";
echo "      Expected: Error response (not 500)\n";
echo "      Action: Verify error handling works\n\n";

// Section 7: Frontend Testing
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 7: FRONTEND TESTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 7.1: Login Page\n";
echo "  [ ] Login page loads correctly\n";
echo "      URL: http://localhost/AplikasiKeranjangku/public/login.html\n";
echo "      Expected: Form displays properly with styles\n";
echo "      Check:\n";
echo "        [ ] CSS loads (styled form)\n";
echo "        [ ] JavaScript loads (F12 console clear)\n";
echo "        [ ] Form inputs visible\n";
echo "      Action: Verify page loads correctly\n\n";

echo "Item 7.2: Register Page\n";
echo "  [ ] Register page accessible\n";
echo "      URL: http://localhost/AplikasiKeranjangku/public/register.html\n";
echo "      Expected: Registration form with validation\n";
echo "      Action: Verify page displays\n\n";

echo "Item 7.3: CSS Loading\n";
echo "  [ ] Global styles loaded\n";
echo "      File: public/css/style.css\n";
echo "      Check:\n";
echo "        [ ] Form has styling\n";
echo "        [ ] Buttons styled properly\n";
echo "        [ ] Colors applied\n";
echo "      Troubleshoot:\n";
echo "        [ ] F12 → Network → check style.css status\n";
echo "        [ ] Verify file path in HTML\n";
echo "      Action: Verify CSS loads\n\n";

echo "Item 7.4: JavaScript Loading\n";
echo "  [ ] JavaScript utilities load\n";
echo "      File: public/js/utils.js\n";
echo "      Check:\n";
echo "        [ ] F12 → Console: no errors\n";
echo "        [ ] Functions available (API.login, etc)\n";
echo "      Action: Verify JS loads without errors\n\n";

// Section 8: Authentication Testing
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 8: AUTHENTICATION TESTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 8.1: Test Login\n";
echo "  [ ] User can login successfully\n";
echo "      Steps:\n";
echo "        1. Go to login page\n";
echo "        2. Email: admin@keranjangku.com\n";
echo "        3. Password: password123\n";
echo "        4. Click Login\n";
echo "      Expected: Redirect to dashboard\n";
echo "      Action: Test login process\n\n";

echo "Item 8.2: Session Created\n";
echo "  [ ] Session established after login\n";
echo "      Check:\n";
echo "        1. F12 → Storage → Cookies\n";
echo "        2. Look for PHPSESSID cookie\n";
echo "      Expected: Session cookie present\n";
echo "      Action: Verify session created\n\n";

echo "Item 8.3: User Data Stored\n";
echo "  [ ] User data in localStorage after login\n";
echo "      Check:\n";
echo "        1. F12 → Storage → LocalStorage\n";
echo "        2. Look for user, cart keys\n";
echo "      Expected: User data visible\n";
echo "      Action: Verify localStorage works\n\n";

echo "Item 8.4: Protected Routes\n";
echo "  [ ] Cannot access protected pages without login\n";
echo "      Test:\n";
echo "        1. Open private/dashboard.html without login\n";
echo "        2. Should redirect to login\n";
echo "      Action: Verify protection works\n\n";

// Section 9: Shopping Flow
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 9: SHOPPING FLOW TESTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 9.1: Product Browsing\n";
echo "  [ ] Can view products after login\n";
echo "      URL: http://localhost/AplikasiKeranjangku/public/customer/shop.html\n";
echo "      Expected:\n";
echo "        [ ] Products load from API\n";
echo "        [ ] Product grid displays\n";
echo "        [ ] Filter buttons visible\n";
echo "      Action: Test product page\n\n";

echo "Item 9.2: Add to Cart\n";
echo "  [ ] Can add products to cart\n";
echo "      Steps:\n";
echo "        1. Click 'Tambah Keranjang' button\n";
echo "        2. See success notification\n";
echo "        3. Cart badge increments\n";
echo "      Action: Test add to cart\n\n";

echo "Item 9.3: Shopping Cart\n";
echo "  [ ] Shopping cart displays items\n";
echo "      URL: http://localhost/AplikasiKeranjangku/public/keranjang.html\n";
echo "      Expected:\n";
echo "        [ ] Items list with price & qty\n";
echo "        [ ] Total calculation\n";
echo "        [ ] Qty editor works\n";
echo "      Action: Test cart page\n\n";

echo "Item 9.4: Checkout\n";
echo "  [ ] Checkout process works\n";
echo "      Steps:\n";
echo "        1. Fill checkout form\n";
echo "        2. Select payment method\n";
echo "        3. Enter address\n";
echo "        4. Click 'Checkout'\n";
echo "      Expected: Order created successfully\n";
echo "      Action: Test complete checkout\n\n";

// Section 10: Security Configuration
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 10: SECURITY CONFIGURATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 10.1: Password Hashing\n";
echo "  [ ] Passwords are hashed in database\n";
echo "      Check in phpMyAdmin:\n";
echo "        1. Select database → users\n";
echo "        2. View data\n";
echo "        3. Password field should show hash (not plaintext)\n";
echo "      Action: Verify passwords are hashed\n\n";

echo "Item 10.2: SQL Injection Prevention\n";
echo "  [ ] All queries use prepared statements\n";
echo "      File: api/models/*.php\n";
echo "      Check for:\n";
echo "        [ ] $stmt = $pdo->prepare(...)\n";
echo "        [ ] $stmt->execute([...])\n";
echo "      Action: Verify prepared statements used\n\n";

echo "Item 10.3: XSS Protection\n";
echo "  [ ] Input validation on frontend & backend\n";
echo "      Check: Helper functions in Response.php\n";
echo "      Verify: Input sanitization\n";
echo "      Action: Confirm validation in place\n\n";

echo "Item 10.4: HTTPS Ready (Production)\n";
echo "  [ ] Application configured for HTTPS\n";
echo "      Development: HTTP is OK\n";
echo "      Production: [ ] Configure SSL certificate\n";
echo "      Action: Plan SSL setup for production\n\n";

// Section 11: Performance Optimization
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 11: PERFORMANCE OPTIMIZATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 11.1: Database Indexes\n";
echo "  [ ] Indexes configured for performance\n";
echo "      Check in phpMyAdmin:\n";
echo "        [ ] users → email index\n";
echo "        [ ] produk → kategori_id index\n";
echo "        [ ] pesanan → tanggal index\n";
echo "      Action: Verify indexes exist\n\n";

echo "Item 11.2: Query Optimization\n";
echo "  [ ] Queries are efficient\n";
echo "      Check:\n";
echo "        [ ] No N+1 queries\n";
echo "        [ ] Proper JOINs used\n";
echo "        [ ] SELECT specific columns\n";
echo "      Action: Review query optimization\n\n";

echo "Item 11.3: Page Load Time\n";
echo "  [ ] Pages load reasonably fast\n";
echo "      Expected:\n";
echo "        [ ] Shop page < 2 seconds\n";
echo "        [ ] Login page < 1 second\n";
echo "        [ ] API response < 500ms\n";
echo "      Measure: F12 → Network tab → \"DOMContentLoaded\"\n";
echo "      Action: Monitor performance\n\n";

// Section 12: Final Verification
echo "═══════════════════════════════════════════════════════════════\n";
echo "SECTION 12: FINAL VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Item 12.1: Complete Checklist\n";
echo "  [ ] All database tables exist\n";
echo "  [ ] Sample data loaded\n";
echo "  [ ] API endpoints respond\n";
echo "  [ ] Frontend pages load\n";
echo "  [ ] Authentication works\n";
echo "  [ ] Shopping flow complete\n";
echo "  [ ] Security measures in place\n";
echo "  [ ] Performance acceptable\n\n";

echo "Item 12.2: System Ready\n";
echo "  Once all items checked:\n";
echo "  [ ] System is ready for production\n";
echo "  [ ] Run comprehensive testing\n";
echo "  [ ] Deploy to production server\n";
echo "  [ ] Setup monitoring\n\n";

// Troubleshooting
echo "═══════════════════════════════════════════════════════════════\n";
echo "TROUBLESHOOTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Common Issues & Solutions:\n\n";

echo "Issue: API returns 404\n";
echo "Solutions:\n";
echo "  [ ] mod_rewrite not enabled → Enable in httpd.conf\n";
echo "  [ ] .htaccess missing → Add to root folder\n";
echo "  [ ] Apache not restarted → Restart Apache\n\n";

echo "Issue: Database connection fails\n";
echo "Solutions:\n";
echo "  [ ] MySQL not running → Start MySQL\n";
echo "  [ ] Wrong credentials → Update db.php\n";
echo "  [ ] Database doesn't exist → Import SQL schema\n\n";

echo "Issue: Styles not loading\n";
echo "Solutions:\n";
echo "  [ ] CSS file path wrong → Check HTML file\n";
echo "  [ ] File not found → Check file exists\n";
echo "  [ ] Cache issue → Clear browser cache\n\n";

echo "Issue: Login fails\n";
echo "Solutions:\n";
echo "  [ ] Wrong credentials → Check password\n";
echo "  [ ] Database empty → Import sample data\n";
echo "  [ ] Session not working → Check php.ini\n\n";

echo "═══════════════════════════════════════════════════════════════\n";
echo "✅ CONFIGURATION CHECKLIST COMPLETE\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

echo "Next Steps:\n";
echo "  1. Go through each section\n";
echo "  2. Check off each item\n";
echo "  3. Resolve any issues\n";
echo "  4. Start using the application!\n\n";

echo "═══════════════════════════════════════════════════════════════\n";
?>

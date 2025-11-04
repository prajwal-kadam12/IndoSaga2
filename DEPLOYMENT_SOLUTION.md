# 🚀 cPanel Deployment - Database Fix Solution

## ❌ Problem: Data Display Nahi Ho Raha

Jab aap cPanel par deploy karte ho, **products/data display nahi** ho raha kyunki:

1. `.env` file properly configure nahi hai
2. Database credentials PHP files ko nahi mil rahe
3. File permissions galat ho sakti hain

---

## ✅ Complete Solution (Step-by-Step)

### Step 1: `.env` File Properly Configure Karein

cPanel par upload karne ke baad, `.env` file banayein with **EXACT** credentials:

```env
# =============================================================================
# Database Configuration (MOST IMPORTANT!)
# =============================================================================
DB_HOST=localhost
DB_PORT=3306
DB_NAME=cybaemtechnet_indosagaFurniture
DB_USER=cybaemtechnet_indosagaFurniture
DB_PASSWORD=Prajwal@12

# Application Settings
NODE_ENV=production
PORT=80

# Your Domain
APP_URL=https://yourdomain.com
BASE_URL=https://yourdomain.com

# Auth0 Configuration
AUTH0_CLIENT_ID=PjevU1GrQZxrQtSxA1osNDAWVvDkxg4R
AUTH0_CLIENT_SECRET=ISrAVZ7q2f-jBydr70XoBIGbpyDlrZ0TUZiPMeapRA6IvUQRouH71wpWnrNulnxG
AUTH0_DOMAIN=dev-xi31sc33g5dzke7b.us.auth0.com
AUTH0_ISSUER_BASE_URL=https://dev-xi31sc33g5dzke7b.us.auth0.com

# Razorpay
RAZORPAY_KEY_ID=rzp_live_RGEyzHfs4aPht7
RAZORPAY_SECRET=hwDFYFTbtoAVVjXpELe4VAID

# Email Configuration
SMTP_USERNAME=kadamprajwal358@gmail.com
SMTP_PASSWORD=yczy amgb yzge yqjs
ADMIN_EMAIL=kadamprajwal358@gmail.com
FROM_EMAIL=noreply@indosaga.com
FROM_NAME=IndoSaga Furniture
```

---

### Step 2: cPanel Par Correct File Structure

```
public_html/
├── api/                    ← PHP backend (MUST upload)
│   ├── bootstrap.php       ← Loads .env file
│   ├── database/
│   │   └── mysql_connection.php  ← Database connection
│   ├── products/
│   ├── categories/
│   └── ... (sab PHP files)
├── dist/                   ← Frontend build (npm run build se)
├── public/                 ← Images
├── .env                    ← Environment variables (CRITICAL!)
├── .htaccess              ← URL rewriting
└── index.php              ← Main entry point
```

---

### Step 3: Test Database Connection

cPanel par ye file upload karein to test connection:

**`test-db.php`** (root folder mein):

```php
<?php
// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
        putenv(trim($name) . '=' . trim($value));
    }
}

// Test database connection
echo "<h1>Database Connection Test</h1>";
echo "<hr>";

$host = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? 'NOT SET';
$port = getenv('DB_PORT') ?: $_ENV['DB_PORT'] ?? 'NOT SET';
$dbname = getenv('DB_NAME') ?: $_ENV['DB_NAME'] ?? 'NOT SET';
$username = getenv('DB_USER') ?: $_ENV['DB_USER'] ?? 'NOT SET';
$password = getenv('DB_PASSWORD') ?: $_ENV['DB_PASSWORD'] ?? 'NOT SET';

echo "<h3>Environment Variables:</h3>";
echo "DB_HOST: " . $host . "<br>";
echo "DB_PORT: " . $port . "<br>";
echo "DB_NAME: " . $dbname . "<br>";
echo "DB_USER: " . $username . "<br>";
echo "DB_PASSWORD: " . (empty($password) ? 'NOT SET' : '***SET***') . "<br>";
echo "<hr>";

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<h3 style='color:green'>✅ DATABASE CONNECTION SUCCESSFUL!</h3>";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch();
    echo "<p>Products in database: " . $result['count'] . "</p>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $result = $stmt->fetch();
    echo "<p>Categories in database: " . $result['count'] . "</p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color:red'>❌ DATABASE CONNECTION FAILED!</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
```

**Access:** `https://yourdomain.com/test-db.php`

---

### Step 4: Check File Permissions

cPanel File Manager mein:

```
api/                    → 755
api/storage/            → 777 (write permission needed)
api/storage/logs/       → 777
public/uploads/         → 777
.env                    → 644 (readable but secure)
index.php              → 644
```

**How to set:**
1. cPanel → File Manager
2. Right-click folder → Change Permissions
3. Set as shown above

---

### Step 5: Verify PHP Version & Extensions

cPanel → **Select PHP Version**

**Required:**
- PHP Version: **7.4 or higher** (8.0+ recommended)
- Extensions (must be enabled):
  - ✅ pdo
  - ✅ pdo_mysql
  - ✅ mysqli
  - ✅ mbstring
  - ✅ curl
  - ✅ json
  - ✅ openssl

---

## 🧪 Testing Checklist

After deployment, test these URLs:

1. **Homepage:**
   ```
   https://yourdomain.com
   ```
   
2. **Database Test:**
   ```
   https://yourdomain.com/test-db.php
   ```

3. **API Endpoints:**
   ```
   https://yourdomain.com/api/products
   https://yourdomain.com/api/categories
   https://yourdomain.com/api/products/featured
   ```

4. **Frontend Data Display:**
   - Homepage should show products
   - Categories should load
   - Product cards should display

---

## 🔧 Common Issues & Fixes

### Issue 1: "No products found" Message

**Cause:** Database credentials wrong ya `.env` file missing

**Fix:**
1. Check `.env` file exists in root (`public_html/.env`)
2. Verify credentials match cPanel MySQL database
3. Run `test-db.php` to confirm connection

---

### Issue 2: API Returning Empty Array `[]`

**Cause:** Database empty or table names wrong

**Fix:**
1. Import `scripts/mysql-schema.sql` in phpMyAdmin
2. Verify tables exist: `categories`, `products`, etc.
3. Check data exists: `SELECT * FROM products;`

---

### Issue 3: 500 Internal Server Error

**Cause:** PHP error or file permissions

**Fix:**
1. Check `api/storage/logs/php_errors.log`
2. Set correct file permissions (755 for folders)
3. Enable error display temporarily:
   ```php
   // Add to index.php top
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

---

### Issue 4: .env File Not Loading

**Cause:** File path wrong or file not uploaded

**Fix:**
1. Verify `.env` is in root folder (same level as `index.php`)
2. Check file name is exactly `.env` (not `.env.txt`)
3. Verify `api/bootstrap.php` is loading it correctly

---

## 📞 Quick Debug Commands

### Check if .env is loaded:
```php
<?php
var_dump(getenv('DB_HOST'));
var_dump($_ENV['DB_HOST']);
?>
```

### Check PHP info:
```php
<?php phpinfo(); ?>
```

### Check database tables:
```sql
SHOW TABLES;
SELECT COUNT(*) FROM products;
```

---

## ✅ Final Checklist

Before declaring success:

- [ ] `.env` file uploaded with correct credentials
- [ ] All files uploaded (api/, dist/, public/)
- [ ] File permissions set correctly
- [ ] PHP version 7.4+ selected
- [ ] Required PHP extensions enabled
- [ ] Database schema imported
- [ ] Sample data exists in database
- [ ] `test-db.php` shows successful connection
- [ ] API endpoints return data (not empty array)
- [ ] Frontend displays products correctly
- [ ] No console errors in browser

---

## 🎯 Main Point

**The KEY is the `.env` file!** PHP backend cannot work without it. Make absolutely sure:

1. ✅ `.env` file exists in `public_html/`
2. ✅ Database credentials are **EXACTLY** correct
3. ✅ File permissions allow PHP to read it (644)
4. ✅ `api/bootstrap.php` is loading it properly

Agar ye sab sahi hai, toh data fetch ho jayega! 🎉

---

**Need Help?** Run `test-db.php` and share the output!

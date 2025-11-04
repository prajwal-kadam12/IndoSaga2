# 🚀 cPanel Deployment - Quick Guide (Hindi + English)

## ✅ **Ab Database Credentials Kaise Configure Karein**

### 📁 **Step 1: Database Config File Edit Karein**

**File Location:** `api/config/database_config.php`

Ye file ab **hardcoded credentials** use karti hai - **NO .env file needed!** ✅

**Current Configuration:**
```php
define('DB_HOST', '82.25.105.94');
define('DB_PORT', '3306');
define('DB_NAME', 'cybaemtechnet_indosagaFurniture');
define('DB_USER', 'cybaemtechnet_indosagaFurniture');
define('DB_PASSWORD', 'Prajwal@12');
```

---

### 🔧 **For cPanel Deployment:**

Jab aap cPanel par deploy karo, to sirf **ek file** edit karo:

**File:** `api/config/database_config.php`

```php
<?php
// cPanel database credentials (update with yours)
define('DB_HOST', 'localhost');              // cPanel par 'localhost' use karein
define('DB_PORT', '3306');                    // Usually 3306
define('DB_NAME', 'cpanel_user_indosaga');   // Your cPanel database name
define('DB_USER', 'cpanel_user_dbuser');     // Your cPanel database user
define('DB_PASSWORD', 'your_password_here'); // Your cPanel database password
?>
```

---

## 📦 **cPanel Deployment Steps**

### **Step 1: Build Frontend**
```bash
npm run build
```
Ye `dist/` folder create karega.

---

### **Step 2: Upload Files to cPanel**

**Files to Upload:**
```
public_html/
├── api/                           ← Complete folder (with database_config.php)
├── dist/                          ← npm run build output
├── public/                        ← Images & uploads
├── index.php                      ← Main entry point
├── .htaccess                      ← URL rewriting
└── test-connection.php            ← (Optional) Test file
```

**Important:** `.env` file upload **NAHI** karna padega! ✅

---

### **Step 3: Configure Database (cPanel)**

1. **cPanel → MySQL Databases**
2. Create database: `username_indosaga`
3. Create user: `username_dbuser`
4. Add user to database (ALL PRIVILEGES)
5. Note credentials

---

### **Step 4: Edit Database Config**

cPanel File Manager mein:
1. Go to: `public_html/api/config/database_config.php`
2. Right-click → Edit
3. Update these values:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'username_indosaga');
   define('DB_USER', 'username_dbuser');
   define('DB_PASSWORD', 'your_password');
   ```
4. Save

---

### **Step 5: Import Database Schema**

1. **cPanel → phpMyAdmin**
2. Select your database
3. Click **Import**
4. Upload: `scripts/mysql-schema.sql`
5. Click **Go**

---

### **Step 6: Set File Permissions**

```
api/storage/        → 777
api/storage/logs/   → 777
public/uploads/     → 777
```

---

### **Step 7: Test Deployment**

1. **Test Database Connection:**
   ```
   https://yourdomain.com/test-connection.php
   ```
   Should show: ✅ Database connection successful

2. **Test API:**
   ```
   https://yourdomain.com/api/products
   https://yourdomain.com/api/categories
   ```
   Should return JSON data

3. **Test Homepage:**
   ```
   https://yourdomain.com
   ```
   Should display products and categories

---

## 🎯 **Key Advantage**

### ❌ **Old Way (Environment Variables):**
```
Upload files
Create .env file
Add DB_HOST, DB_NAME, etc.
Multiple files to manage
```

### ✅ **New Way (Config File):**
```
Upload files
Edit ONE file: api/config/database_config.php
Done! ✅
```

---

## 🔧 **Troubleshooting**

### Issue: "Database connection failed"

**Solution:**
1. Check `api/config/database_config.php` - credentials sahi hain?
2. For cPanel, `DB_HOST` should be `'localhost'`
3. Verify database exists in cPanel
4. Check user has privileges

---

### Issue: "No products found"

**Solution:**
1. Import `scripts/mysql-schema.sql` in phpMyAdmin
2. Verify tables exist: `SHOW TABLES;`
3. Check data: `SELECT COUNT(*) FROM products;`

---

### Issue: "500 Internal Server Error"

**Solution:**
1. Check PHP error logs: `api/storage/logs/php_errors.log`
2. Verify file permissions (755 for folders, 644 for files)
3. Enable error display temporarily:
   ```php
   // Add to index.php
   ini_set('display_errors', 1);
   ```

---

## ✅ **Deployment Checklist**

- [ ] `npm run build` completed
- [ ] All files uploaded to cPanel
- [ ] Database created in cPanel
- [ ] `api/config/database_config.php` updated with cPanel credentials
- [ ] Database schema imported via phpMyAdmin
- [ ] File permissions set correctly (777 for storage folders)
- [ ] `test-connection.php` shows green ✅
- [ ] API endpoints return data (not empty)
- [ ] Homepage displays products correctly

---

## 📝 **Important Notes**

1. **For External Database (current setup):**
   - Keep `DB_HOST = '82.25.105.94'` (external IP)
   - Keep current credentials

2. **For cPanel Database (future):**
   - Change `DB_HOST = 'localhost'`
   - Update with cPanel database credentials

3. **Security:**
   - After deployment, delete `test-connection.php`
   - Set `database_config.php` to 644 permissions
   - Never commit this file to public Git repos

---

## 🎉 **Summary**

**Ab deployment bahut simple hai:**

1. Build frontend: `npm run build`
2. Upload files to cPanel
3. Edit **ek hi file**: `api/config/database_config.php`
4. Import database schema
5. Test and launch! 🚀

**No .env file needed!** ✅
**Single config file!** ✅
**Easy to update!** ✅

---

**Questions?** Test using: `https://yourdomain.com/test-connection.php`

Last Updated: November 4, 2025

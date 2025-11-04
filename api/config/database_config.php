<?php
/**
 * Database Configuration for IndoSaga Furniture
 * cPanel Deployment - Hardcoded Credentials
 * 
 * IMPORTANT: Update these values with your actual database credentials
 */

// =============================================================================
// MySQL Database Configuration
// =============================================================================

// For cPanel hosting, use 'localhost' as host
define('DB_HOST', '82.25.105.94');
define('DB_PORT', '3306');
define('DB_NAME', 'cybaemtechnet_indosagaFurniture');
define('DB_USER', 'cybaemtechnet_indosagaFurniture');
define('DB_PASSWORD', 'Prajwal@12');

// Database charset
define('DB_CHARSET', 'utf8mb4');

// =============================================================================
// For cPanel Deployment Instructions:
// =============================================================================
// 1. Update the values above with your cPanel MySQL credentials
// 2. For cPanel, DB_HOST is usually 'localhost'
// 3. Database name format: username_databasename (e.g., cpanel_indosaga)
// 4. User format: username_dbuser (e.g., cpanel_indosaga_user)
// 5. Password: Your secure database password from cPanel
// =============================================================================

// Connection helper function
function getDatabaseCredentials() {
    return [
        'host' => DB_HOST,
        'port' => DB_PORT,
        'database' => DB_NAME,
        'username' => DB_USER,
        'password' => DB_PASSWORD,
        'charset' => DB_CHARSET
    ];
}

// Test connection function
function testDatabaseConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return true;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
}

?>

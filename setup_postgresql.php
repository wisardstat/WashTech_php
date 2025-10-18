<?php
/**
 * PostgreSQL Setup Script for WashTech Laravel Project
 * This script helps configure PostgreSQL connection
 */

echo "=== PostgreSQL Setup for WashTech ===\n\n";

// Check if PostgreSQL extension is available
if (extension_loaded('pdo_pgsql')) {
    echo "✅ PostgreSQL PDO extension is available\n";
} else {
    echo "❌ PostgreSQL PDO extension is NOT available\n";
    echo "Please install php-pgsql extension\n";
    exit(1);
}

// Test connection parameters
$host = '172.19.32.1';
$port = '5432';
$database = 'washtech_db';
$username = 'postgres';
$password = 'matrix2805'; // Updated with actual password

echo "\n=== Connection Test ===\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Database: $database\n";
echo "Username: $username\n";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$database";
    $pdo = new PDO($dsn, $username, $password);
    echo "✅ PostgreSQL connection successful!\n";
} catch (PDOException $e) {
    echo "❌ PostgreSQL connection failed: " . $e->getMessage() . "\n";
    echo "\nPlease ensure:\n";
    echo "1. PostgreSQL server is running\n";
    echo "2. Database 'washtech_db' exists\n";
    echo "3. User 'postgres' has proper permissions\n";
    echo "4. Password is correct\n";
}

echo "\n=== Environment Configuration ===\n";
echo "Add these lines to your .env file:\n";
echo "DB_CONNECTION=pgsql\n";
echo "DB_HOST=127.0.0.1\n";
echo "DB_PORT=5432\n";
echo "DB_DATABASE=washtech_db\n";
echo "DB_USERNAME=postgres\n";
echo "DB_PASSWORD=your_actual_password\n";

echo "\n=== Alternative Connection String ===\n";
echo "DATABASE_URL=pgsql://postgres:your_password@127.0.0.1:5432/washtech_db\n";

echo "\n=== Next Steps ===\n";
echo "1. Update your .env file with the correct PostgreSQL credentials\n";
echo "2. Run: php artisan config:clear\n";
echo "3. Run: php artisan migrate\n";
echo "4. Run: php artisan db:seed\n";

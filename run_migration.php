<?php
// Simple migration runner
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration (tương tự như config/db.php nhưng đơn giản hơn)
$dbHost = 'localhost';
$dbUser = 'root'; 
$dbPass = '';
$dbName = 'work_schedule'; // Tên database thực tế

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Chạy migration
    $sql = "ALTER TABLE users ADD COLUMN passcode VARCHAR(128) NULL AFTER password";
    $pdo->exec($sql);
    
    echo "✅ Migration thành công: Đã thêm cột passcode vào bảng users\n";
    
    // Kiểm tra cột đã được tạo
    $result = $pdo->query("DESCRIBE users");
    echo "\n📋 Cấu trúc bảng users hiện tại:\n";
    foreach ($result as $row) {
        echo "- {$row['Field']}: {$row['Type']}\n";
    }
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "⚠️  Cột passcode đã tồn tại, không cần migration\n";
    } else {
        echo "❌ Lỗi migration: " . $e->getMessage() . "\n";
    }
}
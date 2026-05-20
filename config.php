<?php
// 数据库配置
define('DB_HOST', 'localhost');
define('DB_NAME', 'capybara_app');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 连接数据库
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // 检查数据库是否存在，不存在则创建
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET " . DB_CHARSET . " COLLATE " . DB_CHARSET . "_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}
?>

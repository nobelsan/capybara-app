<?php
/**
 * 水豚成长记 - 安装脚本
 * 访问此文件进行数据库初始化
 */

echo '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐹 水豚成长记 - 安装</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #fff9e6 0%, #ffe4b5 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            background: linear-gradient(135deg, #ff6b35 0%, #ff9f43 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 30px;
        }
        .step {
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 2px solid #eee;
        }
        .step.success {
            border-color: #2ed573;
            background: #f0fff4;
        }
        .step.error {
            border-color: #ee5a5a;
            background: #fff5f5;
        }
        .step-title {
            font-weight: bold;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .success .step-title { color: #2ed573; }
        .error .step-title { color: #ee5a5a; }
        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff9f43 0%, #ff6b35 100%);
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn:hover {
            transform: scale(1.02);
        }
        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        .success-msg {
            text-align: center;
            padding: 30px;
        }
        .success-msg .emoji {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .success-msg a {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #ff9f43 0%, #ff6b35 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            margin-top: 20px;
        }
        .config-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .config-info code {
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
';

$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    echo '<div class="step error">
            <div class="step-title">❌ 配置文件不存在</div>
            <p>请确保 config.php 文件存在于同一目录下</p>
          </div>';
    echo '</div></body></html>';
    exit;
}

require_once $configFile;

$installed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 读取SQL文件
        $sql = file_get_contents(__DIR__ . '/database.sql');
        
        if ($sql === false) {
            throw new Exception('无法读取 database.sql 文件');
        }
        
        // 执行SQL
        $pdo->exec($sql);
        
        echo '<div class="success-msg">
                <div class="emoji">🎉</div>
                <h2>安装成功！</h2>
                <p>数据库已初始化完成</p>
                <a href="index.php">开始使用 →</a>
              </div>';
        
        $installed = true;
        
    } catch (Exception $e) {
        echo '<div class="step error">
                <div class="step-title">❌ 安装失败</div>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
              </div>';
    }
}

if (!$installed) {
    echo '<h1>🐹 水豚成长记 - 安装</h1>';
    
    // 显示配置信息
    echo '<div class="config-info">
            <strong>数据库配置：</strong><br>
            主机：<code>' . htmlspecialchars(DB_HOST) . '</code><br>
            数据库：<code>' . htmlspecialchars(DB_NAME) . '</code><br>
            用户：<code>' . htmlspecialchars(DB_USER) . '</code>
          </div>';
    
    // 检查连接
    try {
        // 测试连接
        $test = $pdo->query('SELECT 1');
        echo '<div class="step success">
                <div class="step-title">✅ 数据库连接成功</div>
                <p>可以正常连接到数据库</p>
              </div>';
        
        // 检查表是否已存在
        $stmt = $pdo->query("SHOW TABLES LIKE 'user_state'");
        if ($stmt->rowCount() > 0) {
            echo '<div class="step success">
                    <div class="step-title">ℹ️ 数据库已安装</div>
                    <p>数据表已存在，如果需要重新安装，请先删除数据库表</p>
                  </div>
            <div class="success-msg">
                <div class="emoji">🐹</div>
                <a href="index.php">直接使用 →</a>
            </div>';
        } else {
            echo '<div class="step">
                    <div class="step-title">📋 准备安装</div>
                    <p>点击下方按钮创建数据表和初始数据</p>
                  </div>
            <form method="POST">
                <button type="submit" class="btn">开始安装 🚀</button>
            </form>';
        }
        
    } catch (Exception $e) {
        echo '<div class="step error">
                <div class="step-title">❌ 数据库连接失败</div>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
                <p style="margin-top: 10px;">请检查 config.php 中的数据库配置是否正确</p>
              </div>';
    }
}

echo '    </div>
</body>
</html>';

<?php
header('Content-Type: application/json');
require_once '../config.php';

try {
    $stmt = $pdo->prepare("SELECT * FROM task_records ORDER BY created_at DESC LIMIT 100");
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $records
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

<?php
header('Content-Type: application/json');
require_once '../config.php';

try {
    $stmt = $pdo->prepare("SELECT * FROM rewards ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    $rewards = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $rewards
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

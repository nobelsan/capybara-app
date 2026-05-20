<?php
header('Content-Type: application/json');
require_once '../config.php';

try {
    // 获取用户状态
    $stmt = $pdo->prepare("SELECT points, honor FROM user_state WHERE id = 1");
    $stmt->execute();
    $state = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 获取水豚阶段
    $honor = $state['honor'];
    $stage = 0;
    $stages = [
        ['name' => '水豚宝宝', 'required' => 0, 'size' => 80, 'accessories' => []],
        ['name' => '小水豚', 'required' => 10, 'size' => 100, 'accessories' => ['🎀']],
        ['name' => '水豚少年', 'required' => 30, 'size' => 120, 'accessories' => ['🎀', '🕶️']],
        ['name' => '水豚青年', 'required' => 60, 'size' => 140, 'accessories' => ['🎀', '🕶️', '🎩']],
        ['name' => '水豚大师', 'required' => 100, 'size' => 160, 'accessories' => ['🎀', '🕶️', '🎩', '👑']]
    ];
    
    foreach ($stages as $i => $s) {
        if ($honor >= $s['required']) {
            $stage = $i;
        }
    }
    
    $currentStage = $stages[$stage];
    $nextStage = isset($stages[$stage + 1]) ? $stages[$stage + 1] : null;
    
    echo json_encode([
        'success' => true,
        'data' => [
            'points' => $state['points'],
            'honor' => $state['honor'],
            'stage' => $currentStage,
            'nextStage' => $nextStage
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

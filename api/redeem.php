<?php
header('Content-Type: application/json');
require_once '../config.php';

try {
    $rewardId = isset($_POST['reward_id']) ? (int)$_POST['reward_id'] : 0;
    
    // 获取奖励信息
    $stmt = $pdo->prepare("SELECT * FROM rewards WHERE id = ?");
    $stmt->execute([$rewardId]);
    $reward = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$reward) {
        echo json_encode(['success' => false, 'message' => '奖励不存在']);
        exit;
    }
    
    // 检查积分是否足够
    $stmt = $pdo->prepare("SELECT points FROM user_state WHERE id = 1");
    $stmt->execute();
    $state = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($state['points'] < $reward['points_cost']) {
        echo json_encode(['success' => false, 'message' => '积分不足']);
        exit;
    }
    
    $pdo->beginTransaction();
    
    // 扣除积分
    $stmt = $pdo->prepare("UPDATE user_state SET points = points - ? WHERE id = 1");
    $stmt->execute([$reward['points_cost']]);
    
    // 添加记录
    $description = "兑换了 " . $reward['name'];
    $stmt = $pdo->prepare("INSERT INTO task_records (type, description, points_change, honor_change) VALUES (?, ?, ?, ?)");
    $stmt->execute(['redeem', $description, -$reward['points_cost'], 0]);
    
    // 获取更新后的状态
    $stmt = $pdo->prepare("SELECT points, honor FROM user_state WHERE id = 1");
    $stmt->execute();
    $newState = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $pdo->commit();
    
    // 获取水豚阶段
    $honor = $newState['honor'];
    $stages = [
        ['name' => '水豚宝宝', 'required' => 0, 'size' => 80, 'accessories' => []],
        ['name' => '小水豚', 'required' => 10, 'size' => 100, 'accessories' => ['🎀']],
        ['name' => '水豚少年', 'required' => 30, 'size' => 120, 'accessories' => ['🎀', '🕶️']],
        ['name' => '水豚青年', 'required' => 60, 'size' => 140, 'accessories' => ['🎀', '🕶️', '🎩']],
        ['name' => '水豚大师', 'required' => 100, 'size' => 160, 'accessories' => ['🎀', '🕶️', '🎩', '👑']]
    ];
    
    $stage = 0;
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
            'points' => $newState['points'],
            'honor' => $newState['honor'],
            'stage' => $currentStage,
            'nextStage' => $nextStage
        ]
    ]);
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

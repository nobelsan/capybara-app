-- 水豚成长记应用数据库结构
-- 创建时间: 2026-05-19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 用户状态表
CREATE TABLE IF NOT EXISTS `user_state` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `points` int(11) NOT NULL DEFAULT 0,
  `honor` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 初始用户数据
INSERT INTO `user_state` (`id`, `points`, `honor`) VALUES
(1, 0, 0);

-- 任务记录表
CREATE TABLE IF NOT EXISTS `task_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` enum('task','redeem') NOT NULL DEFAULT 'task',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points_change` int(11) NOT NULL,
  `honor_change` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 奖励物品表
CREATE TABLE IF NOT EXISTS `rewards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emoji` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points_cost` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 初始奖励数据
INSERT INTO `rewards` (`id`, `name`, `emoji`, `points_cost`, `sort_order`) VALUES
(1, '看动画片30分钟', '📺', 5, 1),
(2, '买小玩具', '🧸', 10, 2),
(3, '去公园玩', '🎢', 15, 3),
(4, '买冰激凌', '🍦', 8, 4),
(5, '买新绘本', '📚', 20, 5);

COMMIT;

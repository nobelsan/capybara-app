<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐹 水豚成长记</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- 首页 -->
        <div class="page active" id="page-home">
            <h1>🐹 水豚成长记</h1>
            
            <div class="points-grid">
                <div class="point-card points">
                    <div class="point-emoji">💰</div>
                    <div class="point-value points">0</div>
                    <div class="point-label">当前积分</div>
                </div>
                <div class="point-card honor">
                    <div class="point-emoji">🏆</div>
                    <div class="point-value honor">0</div>
                    <div class="point-label">荣誉值</div>
                </div>
            </div>
            
            <div class="capybara-container">
                <div class="capybara-wrapper">
                    <div class="capybara-accessories"></div>
                    <div class="capybara">🐹</div>
                    <div class="capybara-name">水豚宝宝</div>
                </div>
                
                <div class="progress-container">
                    <div class="progress-info">
                        <span>距离 小水豚</span>
                        <span>0/10</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 0%"></div>
                    </div>
                </div>
            </div>
            
            <button class="checkin-btn" id="checkin-btn">
                <span class="emoji">✅</span>
                <span>打卡</span>
                <span style="font-size: 14px; opacity: 0.9;">+1</span>
            </button>
        </div>
        
        <!-- 记录页 -->
        <div class="page" id="page-records">
            <h1>📝 历史记录</h1>
            <div class="records-list" id="records-list"></div>
        </div>
        
        <!-- 兑换页 -->
        <div class="page" id="page-redeem">
            <h1>🎁 积分兑换</h1>
            
            <div class="points-grid" style="margin-bottom: 30px;">
                <div class="point-card points">
                    <div class="point-emoji">💰</div>
                    <div class="point-value points">0</div>
                    <div class="point-label">当前积分</div>
                </div>
                <div class="point-card honor">
                    <div class="point-emoji">🏆</div>
                    <div class="point-value honor">0</div>
                    <div class="point-label">荣誉值</div>
                </div>
            </div>
            
            <div class="rewards-grid" id="rewards-grid"></div>
        </div>
        
        <!-- 宠物页 -->
        <div class="page" id="page-pet">
            <h1>🐹 我的水豚</h1>
            
            <div class="capybara-container">
                <div class="capybara-wrapper">
                    <div class="capybara-accessories"></div>
                    <div class="capybara">🐹</div>
                    <div class="capybara-name">水豚宝宝</div>
                </div>
            </div>
            
            <h2 style="font-size: 20px; color: #666; margin-bottom: 20px;">🎯 成长历程</h2>
            <div class="stages-list" id="stages-list"></div>
        </div>
    </div>
    
    <!-- 底部导航 -->
    <nav class="nav">
        <button class="nav-btn active" data-page="home">
            <span style="font-size: 24px;">🏠</span>
            <span>首页</span>
        </button>
        <button class="nav-btn" data-page="records">
            <span style="font-size: 24px;">📝</span>
            <span>记录</span>
        </button>
        <button class="nav-btn" data-page="redeem">
            <span style="font-size: 24px;">🎁</span>
            <span>兑换</span>
        </button>
        <button class="nav-btn" data-page="pet">
            <span style="font-size: 24px;">❤️</span>
            <span>宠物</span>
        </button>
    </nav>
    
    <script src="js/app.js"></script>
</body>
</html>

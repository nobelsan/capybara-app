// 应用状态
let appState = {
    points: 0,
    honor: 0,
    stage: null,
    nextStage: null,
    currentPage: 'home'
};

const stages = [
    { name: '水豚宝宝', required: 0, size: 80, accessories: [], bg: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' },
    { name: '小水豚', required: 10, size: 100, accessories: ['🎀'], bg: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)' },
    { name: '水豚少年', required: 30, size: 120, accessories: ['🎀', '🕶️'], bg: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)' },
    { name: '水豚青年', required: 60, size: 140, accessories: ['🎀', '🕶️', '🎩'], bg: 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)' },
    { name: '水豚大师', required: 100, size: 160, accessories: ['🎀', '🕶️', '🎩', '👑'], bg: 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)' }
];

const celebrations = ['🎉', '⭐', '🌟', '✨', '💫', '🎊', '🎈', '🎁'];

// 显示提示消息
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 2500);
}

// 庆祝动画
function showCelebration() {
    const container = document.createElement('div');
    container.className = 'celebration';
    
    for (let i = 0; i < 12; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.textContent = celebrations[Math.floor(Math.random() * celebrations.length)];
        confetti.style.left = `${30 + Math.random() * 40}%`;
        confetti.style.top = `${40 + Math.random() * 20}%`;
        confetti.style.setProperty('--tx', `${(Math.random() - 0.5) * 400}px`);
        confetti.style.setProperty('--ty', `${-200 - Math.random() * 300}px`);
        container.appendChild(confetti);
    }
    
    document.body.appendChild(container);
    
    setTimeout(() => {
        container.remove();
    }, 1800);
}

// 获取状态
async function getState() {
    try {
        const res = await fetch('api/get_state.php');
        const data = await res.json();
        if (data.success) {
            appState = { ...appState, ...data.data };
            updateUI();
        }
    } catch (e) {
        console.error(e);
    }
}

// 打卡
async function checkin() {
    try {
        const res = await fetch('api/checkin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'description=完成任务'
        });
        const data = await res.json();
        if (data.success) {
            appState = { ...appState, ...data.data };
            updateUI();
            showCelebration();
            showToast('打卡成功！积分+1，荣誉+1');
        } else {
            showToast(data.message, 'error');
        }
    } catch (e) {
        showToast('网络错误', 'error');
        console.error(e);
    }
}

// 兑换
async function redeem(rewardId) {
    try {
        const res = await fetch('api/redeem.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `reward_id=${rewardId}`
        });
        const data = await res.json();
        if (data.success) {
            appState = { ...appState, ...data.data };
            updateUI();
            showCelebration();
            showToast('兑换成功！');
            loadRewards();
        } else {
            showToast(data.message, 'error');
        }
    } catch (e) {
        showToast('网络错误', 'error');
        console.error(e);
    }
}

// 加载奖励
async function loadRewards() {
    try {
        const res = await fetch('api/get_rewards.php');
        const data = await res.json();
        if (data.success) {
            renderRewards(data.data);
        }
    } catch (e) {
        console.error(e);
    }
}

// 加载记录
async function loadRecords() {
    try {
        const res = await fetch('api/get_records.php');
        const data = await res.json();
        if (data.success) {
            renderRecords(data.data);
        }
    } catch (e) {
        console.error(e);
    }
}

// 更新UI
function updateUI() {
    // 更新积分和荣誉
    const pointsEl = document.querySelector('.point-value.points');
    const honorEl = document.querySelector('.point-value.honor');
    if (pointsEl) pointsEl.textContent = appState.points;
    if (honorEl) honorEl.textContent = appState.honor;
    
    // 更新水豚
    updateCapybara();
}

// 更新水豚
function updateCapybara() {
    const capybaraWrapper = document.querySelector('.capybara-wrapper');
    const capybara = document.querySelector('.capybara');
    const capybaraName = document.querySelector('.capybara-name');
    const accessoriesContainer = document.querySelector('.capybara-accessories');
    const progressFill = document.querySelector('.progress-fill');
    const progressInfo = document.querySelector('.progress-info');
    
    if (!capybaraWrapper) return;
    
    // 获取当前阶段
    let currentStageIndex = 0;
    for (let i = stages.length - 1; i >= 0; i--) {
        if (appState.honor >= stages[i].required) {
            currentStageIndex = i;
            break;
        }
    }
    
    const stage = stages[currentStageIndex];
    const nextStage = stages[currentStageIndex + 1];
    
    // 更新背景和尺寸
    capybaraWrapper.style.background = stage.bg;
    capybara.style.fontSize = `${stage.size}px`;
    
    // 更新名字
    if (capybaraName) capybaraName.textContent = stage.name;
    
    // 更新装饰
    if (accessoriesContainer) {
        accessoriesContainer.innerHTML = stage.accessories.map(a => `<span>${a}</span>`).join('');
    }
    
    // 更新进度条
    if (nextStage) {
        const progress = ((appState.honor - stage.required) / (nextStage.required - stage.required)) * 100;
        if (progressFill) progressFill.style.width = `${Math.min(100, progress)}%`;
        if (progressInfo) {
            progressInfo.innerHTML = `
                <span>距离 ${nextStage.name}</span>
                <span>${appState.honor}/${nextStage.required}</span>
            `;
        }
    } else {
        if (progressFill) progressFill.style.width = '100%';
        if (progressInfo) {
            progressInfo.innerHTML = `
                <span>恭喜！已达最高等级</span>
                <span>🎉</span>
            `;
        }
    }
}

// 渲染奖励
function renderRewards(rewards) {
    const container = document.getElementById('rewards-grid');
    if (!container) return;
    
    container.innerHTML = rewards.map(reward => {
        const canRedeem = appState.points >= reward.points_cost;
        return `
            <div class="reward-card ${canRedeem ? 'available' : 'locked'}">
                <div class="reward-emoji">${reward.emoji}</div>
                <div class="reward-name">${reward.name}</div>
                <div class="reward-cost">💰 ${reward.points_cost} 积分</div>
                <button class="redeem-btn" onclick="redeem(${reward.id})" ${!canRedeem ? 'disabled' : ''}>
                    ${canRedeem ? '立即兑换' : '积分不足'}
                </button>
            </div>
        `;
    }).join('');
}

// 渲染记录
function renderRecords(records) {
    const container = document.getElementById('records-list');
    if (!container) return;
    
    if (records.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 50px; color: #999;">
                <div style="font-size: 60px; margin-bottom: 15px;">📝</div>
                <p>还没有记录，快去打卡吧！</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = records.map(record => {
        const isTask = record.type === 'task';
        const time = new Date(record.created_at).toLocaleString('zh-CN', {
            month: 'numeric',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        return `
            <div class="record-item ${record.type}">
                <div class="record-header">
                    <span class="record-emoji">${isTask ? '✅' : '🎁'}</span>
                    <span class="record-desc">${record.description}</span>
                    <div class="record-change ${isTask ? 'positive' : 'negative'}">
                        <div>${isTask ? '+' : ''}${record.points_change} 积分</div>
                        ${record.honor_change > 0 ? `<div style="font-size: 13px;">+${record.honor_change} 荣誉</div>` : ''}
                    </div>
                </div>
                <div class="record-time">${time}</div>
            </div>
        `;
    }).join('');
}

// 切换页面
function switchPage(page) {
    appState.currentPage = page;
    
    // 更新导航按钮
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.page === page) {
            btn.classList.add('active');
        }
    });
    
    // 显示对应页面
    document.querySelectorAll('.page').forEach(p => {
        p.classList.remove('active');
    });
    document.getElementById(`page-${page}`).classList.add('active');
    
    // 加载页面数据
    if (page === 'records') {
        loadRecords();
    } else if (page === 'redeem') {
        loadRewards();
    } else if (page === 'pet') {
        renderStages();
    }
}

// 渲染成长历程
function renderStages() {
    const container = document.getElementById('stages-list');
    if (!container) return;
    
    container.innerHTML = stages.map((stage, index) => {
        let status = 'locked';
        if (appState.honor >= stage.required) {
            status = 'unlocked';
            
            let isCurrent = true;
            if (stages[index + 1] && appState.honor >= stages[index + 1].required) {
                isCurrent = false;
            }
            if (isCurrent) status = 'current';
        }
        
        return `
            <div class="stage-item ${status}">
                <span class="stage-emoji">${status === 'locked' ? '🔒' : '🐹'}</span>
                <div class="stage-info">
                    <div class="stage-name">
                        ${stage.name}
                        ${status === 'current' ? '<span style="color: #ff9f43; font-size: 14px;">(当前)</span>' : ''}
                    </div>
                    <div class="stage-required">需要 ${stage.required} 荣誉值</div>
                </div>
                <div class="stage-accessories">
                    ${stage.accessories.map(a => `<span>${a}</span>`).join('')}
                </div>
            </div>
        `;
    }).join('');
}

// 初始化
document.addEventListener('DOMContentLoaded', async () => {
    // 绑定导航事件
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            switchPage(btn.dataset.page);
        });
    });
    
    // 绑定打卡按钮
    const checkinBtn = document.getElementById('checkin-btn');
    if (checkinBtn) {
        checkinBtn.addEventListener('click', checkin);
    }
    
    // 获取初始数据
    await getState();
});

<?php
$dbFile = 'chat_data.json';
$noticeFile = 'notice_data.json';
$feedbackFile = 'feedback_data.json';

function loadChatData($file) {
    if (!file_exists($file)) {
        $initial = ['status' => 'ai', 'messages' => []];
        file_put_contents($file, json_encode($initial, JSON_UNESCAPED_UNICODE));
        return $initial;
    }
    return json_decode(file_get_contents($file), true);
}

function loadNoticeData($file) {
    if (!file_exists($file)) {
        $initial = [
            [
                'id' => 1,
                'title' => '关于平台在线客服系统全面升级的公告',
                'date' => date('Y-m-d'),
                'content' => '为了进一步提升养老服务质量，优化日常咨询与业务办理体验，平台已于今日对“在线客服系统”进行了全面升级优化。欢迎随时点击在线客服进行咨询！'
            ]
        ];
        file_put_contents($file, json_encode($initial, JSON_UNESCAPED_UNICODE));
        return $initial;
    }
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function loadFeedbackData($file) {
    if (!file_exists($file)) {
        return [];
    }
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=UTF-8');
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    if ($action === 'get_messages') {
        echo json_encode(loadChatData($dbFile));
        exit;
    }

    if ($action === 'switch_status') {
        $data = loadChatData($dbFile);
        $data['status'] = $input['status'] === 'human' ? 'human' : 'ai';
        file_put_contents($dbFile, json_encode($data, JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true, 'status' => $data['status']]);
        exit;
    }

    if ($action === 'send_message') {
        $data = loadChatData($dbFile);
        $text = trim($input['text'] ?? '');
        if (!empty($text)) {
            $data['messages'][] = [
                'sender' => 'agent',
                'name' => '人工客服',
                'id' => 'ADMIN',
                'text' => $text,
                'time' => date('H:i:s')
            ];
            $data['status'] = 'human';
            file_put_contents($dbFile, json_encode($data, JSON_UNESCAPED_UNICODE));
            echo json_encode(['success' => true]);
            exit;
        }
    }

    if ($action === 'get_notices') {
        echo json_encode(loadNoticeData($noticeFile));
        exit;
    }

    if ($action === 'save_notice') {
        $notices = loadNoticeData($noticeFile);
        $id = intval($input['id'] ?? 0);
        $title = trim($input['title'] ?? '');
        $content = trim($input['content'] ?? '');

        if ($id > 0) {
            foreach ($notices as &$n) {
                if (intval($n['id']) === $id) {
                    $n['title'] = $title;
                    $n['content'] = $content;
                    $n['date'] = date('Y-m-d');
                }
            }
        } else {
            $newId = 1;
            if (count($notices) > 0) {
                $ids = array_column($notices, 'id');
                if (!empty($ids)) {
                    $newId = max($ids) + 1;
                }
            }
            array_unshift($notices, [
                'id' => $newId,
                'title' => $title,
                'date' => date('Y-m-d'),
                'content' => $content
            ]);
        }
        file_put_contents($noticeFile, json_encode($notices, JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete_notice') {
        $notices = loadNoticeData($noticeFile);
        $id = intval($input['id'] ?? 0);
        $notices = array_values(array_filter($notices, function($n) use ($id) {
            return intval($n['id']) !== $id;
        }));
        file_put_contents($noticeFile, json_encode($notices, JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'get_feedbacks') {
        echo json_encode(loadFeedbackData($feedbackFile));
        exit;
    }

    if ($action === 'delete_feedback') {
        $feedbacks = loadFeedbackData($feedbackFile);
        $id = intval($input['id'] ?? 0);
        $feedbacks = array_values(array_filter($feedbacks, function($f) use ($id) {
            return intval($f['id']) !== $id;
        }));
        file_put_contents($feedbackFile, json_encode($feedbacks, JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
        exit;
    }

    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - 养老服务平台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
    </style>
</head>
<body class="h-screen flex flex-col text-slate-800">

    <div class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between shadow-sm shrink-0">
        <div class="flex items-center space-x-3">
            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
            <h1 class="text-lg font-bold text-slate-800">养老服务平台管理中心</h1>
        </div>
        <div class="flex items-center space-x-2 bg-slate-100 p-1 rounded-xl">
            <button onclick="switchTab('chat')" id="tab-btn-chat" class="px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-600 shadow-sm">客服聊天工作台</button>
            <button onclick="switchTab('notice')" id="tab-btn-notice" class="px-4 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900">系统公告管理</button>
            <button onclick="switchTab('feedback')" id="tab-btn-feedback" class="px-4 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900">用户意见反馈</button>
        </div>
    </div>

    <div class="flex-1 max-w-5xl w-full mx-auto p-6 overflow-hidden flex flex-col">
        
        <!-- 客服聊天工作台 -->
        <div id="section-chat" class="flex-1 flex flex-col h-full">
            <div class="bg-white border border-slate-200 px-5 py-3 rounded-2xl flex items-center justify-between mb-4 shadow-sm">
                <span class="text-xs text-slate-600 font-medium">实时监控与人工接管控制台</span>
                <div class="flex items-center space-x-3">
                    <div id="status-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                        状态: 加载中...
                    </div>
                    <button onclick="switchChatStatus()" id="switch-btn" class="bg-slate-800 hover:bg-slate-900 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                        切换状态
                    </button>
                </div>
            </div>

            <div id="chat-container" class="flex-1 bg-white border border-slate-200 rounded-2xl p-6 space-y-4 overflow-y-auto shadow-sm"></div>

            <div class="bg-white border border-slate-200 p-4 rounded-2xl mt-4 flex items-center space-x-3 shadow-sm shrink-0">
                <input type="text" id="agent-input" placeholder="输入要回复给用户的内容..." class="flex-1 bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl text-sm focus:outline-none focus:border-blue-500" onkeypress="if(event.key === 'Enter') sendAgentMessage();">
                <button onclick="sendAgentMessage()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl text-sm font-bold transition shadow shrink-0">
                    发送人工回复
                </button>
            </div>
        </div>

        <!-- 系统公告管理 -->
        <div id="section-notice" class="flex-1 flex flex-col h-full hidden space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-sm shrink-0">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 id="form-title" class="text-sm font-bold text-slate-800">发布新公告</h2>
                    <button onclick="resetNoticeForm()" id="cancel-edit-btn" class="text-xs text-slate-400 hover:text-slate-600 hidden">取消编辑</button>
                </div>
                
                <input type="hidden" id="notice-id" value="0">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">公告标题</label>
                    <input type="text" id="notice-title" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500" placeholder="请输入公告标题...">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">公告详细内容</label>
                    <textarea id="notice-content" rows="3" class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl text-sm focus:outline-none focus:border-blue-500 resize-none" placeholder="请输入公告正文内容..."></textarea>
                </div>

                <div class="text-right">
                    <button onclick="saveNotice()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-xs font-bold transition shadow">
                        保存公告
                    </button>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-sm flex-1 flex flex-col min-h-0">
                <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 shrink-0">已发布的公告列表</h3>
                <div id="notice-list-container" class="space-y-3 overflow-y-auto flex-1 pr-1"></div>
            </div>
        </div>

        <!-- 用户意见反馈管理 -->
        <div id="section-feedback" class="flex-1 flex flex-col h-full hidden space-y-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-sm flex-1 flex flex-col min-h-0">
                <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 shrink-0">用户意见与建议列表</h3>
                <div id="feedback-list-container" class="space-y-3 overflow-y-auto flex-1 pr-1"></div>
            </div>
        </div>

    </div>

    <script>
    let currentChatStatus = 'ai';
    window.allNoticesMap = {};

    function switchTab(tab) {
        const chatSection = document.getElementById('section-chat');
        const noticeSection = document.getElementById('section-notice');
        const feedbackSection = document.getElementById('section-feedback');
        
        const chatBtn = document.getElementById('tab-btn-chat');
        const noticeBtn = document.getElementById('tab-btn-notice');
        const feedbackBtn = document.getElementById('tab-btn-feedback');

        chatSection.style.display = 'none';
        noticeSection.style.display = 'none';
        feedbackSection.style.display = 'none';

        chatBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900";
        noticeBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900";
        feedbackBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900";

        if (tab === 'chat') {
            chatSection.style.display = 'flex';
            chatBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-600 shadow-sm";
        } else if (tab === 'notice') {
            noticeSection.style.display = 'flex';
            noticeBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-600 shadow-sm";
            fetchNotices();
        } else if (tab === 'feedback') {
            feedbackSection.style.display = 'flex';
            feedbackBtn.className = "px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-600 shadow-sm";
            fetchFeedbacks();
        }
    }

    function renderMessages(messages) {
        const container = document.getElementById('chat-container');
        if (!messages) return;
        let html = '';
        messages.forEach(msg => {
            if (msg.sender === 'user') {
                html += `
                    <div class="flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">用户</div>
                        <div class="bg-slate-100 p-3.5 rounded-2xl rounded-tl-none text-sm text-slate-800 leading-relaxed max-w-[70%]">
                            ${msg.text} <span class="text-[10px] text-slate-400 block mt-1">${msg.time}</span>
                        </div>
                    </div>
                `;
            } else {
                html += `
                    <div class="flex items-start space-x-3 justify-end">
                        <div class="bg-blue-600 text-white p-3.5 rounded-2xl rounded-tr-none text-sm leading-relaxed max-w-[70%] shadow-sm">
                            <span class="text-[10px] text-blue-200 block mb-1">${msg.name} (${msg.id})</span>
                            ${msg.text} <span class="text-[10px] text-blue-200 block mt-1 text-right">${msg.time}</span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-blue-700 text-white flex items-center justify-center font-bold text-xs shrink-0">客服</div>
                    </div>
                `;
            }
        });
        container.innerHTML = html;
        container.scrollTop = container.scrollHeight;
    }

    function fetchChatData() {
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_messages' })
        })
        .then(res => res.json())
        .then(data => {
            currentChatStatus = data.status;
            const badge = document.getElementById('status-badge');
            const btn = document.getElementById('switch-btn');
            if (currentChatStatus === 'human') {
                badge.className = "px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700";
                badge.innerText = "状态: 人工接管中";
                btn.innerText = "切换为 AI 托管";
            } else {
                badge.className = "px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700";
                badge.innerText = "状态: AI 自动回复中";
                btn.innerText = "接入人工聊天";
            }
            renderMessages(data.messages);
        });
    }

    function switchChatStatus() {
        const newStatus = currentChatStatus === 'human' ? 'ai' : 'human';
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'switch_status', status: newStatus })
        }).then(() => fetchChatData());
    }

    function sendAgentMessage() {
        const input = document.getElementById('agent-input');
        const text = input.value.trim();
        if (!text) return;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'send_message', text: text })
        }).then(() => {
            input.value = '';
            fetchChatData();
        });
    }

    function fetchNotices() {
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_notices' })
        })
        .then(res => res.json())
        .then(notices => {
            const container = document.getElementById('notice-list-container');
            if (!notices || notices.length === 0) {
                container.innerHTML = '<p class="text-xs text-slate-400 p-2">暂无已发布的公告</p>';
                return;
            }
            window.allNoticesMap = {};
            let html = '';
            notices.forEach(n => {
                window.allNoticesMap[n.id] = n;
                html += `
                    <div class="border border-slate-100 p-4 rounded-xl flex items-center justify-between bg-slate-50 shrink-0">
                        <div class="pr-2">
                            <h4 class="text-xs font-bold text-slate-800">${escapeHtml(n.title)}</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">发布日期: ${n.date}</p>
                        </div>
                        <div class="flex items-center space-x-2 shrink-0">
                            <button onclick='editNotice(${n.id})' class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-3 py-1 rounded-lg text-xs font-bold transition">编辑</button>
                            <button onclick="deleteNotice(${n.id})" class="bg-red-100 hover:bg-red-200 text-red-600 px-3 py-1 rounded-lg text-xs font-bold transition">删除</button>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        });
    }

    function fetchFeedbacks() {
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_feedbacks' })
        })
        .then(res => res.json())
        .then(feedbacks => {
            const container = document.getElementById('feedback-list-container');
            if (!feedbacks || feedbacks.length === 0) {
                container.innerHTML = '<p class="text-xs text-slate-400 p-2">暂无用户提交的意见反馈</p>';
                return;
            }
            let html = '';
            feedbacks.forEach(f => {
                html += `
                    <div class="border border-slate-100 p-4 rounded-xl bg-slate-50 space-y-2 shrink-0">
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">${escapeHtml(f.type)}</span>
                                <span class="text-[10px] text-slate-400">时间: ${f.time}</span>
                            </div>
                            <button onclick="deleteFeedback(${f.id})" class="bg-red-100 hover:bg-red-200 text-red-600 px-3 py-1 rounded-lg text-xs font-bold transition">删除</button>
                        </div>
                        <p class="text-xs text-slate-700 leading-relaxed">${escapeHtml(f.content)}</p>
                        <div class="text-[10px] text-slate-500 pt-1">
                            联系方式: <span class="font-medium text-slate-700">${escapeHtml(f.contact)}</span>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        });
    }

    function deleteFeedback(id) {
        if (!confirm('确定要删除这条反馈记录吗？')) return;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_feedback', id: id })
        }).then(() => fetchFeedbacks());
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    function saveNotice() {
        const id = document.getElementById('notice-id').value;
        const title = document.getElementById('notice-title').value.trim();
        const content = document.getElementById('notice-content').value.trim();
        if (!title || !content) {
            alert('标题和内容不能为空！');
            return;
        }
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'save_notice', id: id, title: title, content: content })
        }).then(res => res.json()).then(data => {
            if (data.success) {
                resetNoticeForm();
                fetchNotices();
            }
        });
    }

    function editNotice(id) {
        const n = window.allNoticesMap[id];
        if (!n) return;
        document.getElementById('notice-id').value = n.id;
        document.getElementById('notice-title').value = n.title;
        document.getElementById('notice-content').value = n.content;
        document.getElementById('form-title').innerText = "编辑公告 (ID: " + n.id + ")";
        document.getElementById('cancel-edit-btn').classList.remove('hidden');
    }

    function resetNoticeForm() {
        document.getElementById('notice-id').value = 0;
        document.getElementById('notice-title').value = '';
        document.getElementById('notice-content').value = '';
        document.getElementById('form-title').innerText = "发布新公告";
        document.getElementById('cancel-edit-btn').classList.add('hidden');
    }

    function deleteNotice(id) {
        if (!confirm('确定要删除这条公告吗？')) return;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_notice', id: id })
        }).then(() => fetchNotices());
    }

    // 初始化默认显示聊天工作台
    document.getElementById('section-chat').style.display = 'flex';
    document.getElementById('section-notice').style.display = 'none';
    document.getElementById('section-feedback').style.display = 'none';

    setInterval(fetchChatData, 2000);
    fetchChatData();
    </script>
</body>
</html>
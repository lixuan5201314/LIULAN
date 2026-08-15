<?php
header("Content-Type: text/html; charset=UTF-8");

$feedbackFile = 'feedback_data.json';

// 处理前端提交的反馈请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=UTF-8');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (($input['action'] ?? '') === 'submit_feedback') {
        $type = trim($input['type'] ?? '其他意见');
        $content = trim($input['content'] ?? '');
        $contact = trim($input['contact'] ?? '未留下联系方式');

        if (!empty($content)) {
            $feedbacks = [];
            if (file_exists($feedbackFile)) {
                $feedbacks = json_decode(file_get_contents($feedbackFile), true) ?: [];
            }

            $newFeedback = [
                'id' => time(),
                'type' => $type,
                'content' => $content,
                'contact' => empty($contact) ? '未留下联系方式' : $contact,
                'time' => date('Y-m-d H:i:s')
            ];

            array_unshift($feedbacks, $newFeedback);
            file_put_contents($feedbackFile, json_encode($feedbacks, JSON_UNESCAPED_UNICODE));

            echo json_encode(['success' => true]);
            exit;
        }
        echo json_encode(['success' => false, 'message' => '内容不能为空']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>意见反馈 - 养老服务平台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(90deg, #9be9ff, #ffacd2, #5b85d2, #2c4271); background-attachment: fixed; min-height: 100vh; }
    </style>
</head>
<body class="p-4 sm:p-6 text-slate-800 flex flex-col justify-between min-h-screen">

    <div class="max-w-xl w-full mx-auto space-y-4">
        <!-- 顶部导航栏 / 标题卡片 -->
        <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-blue-600">意见反馈中心</h1>
                <p class="text-xs text-slate-500 mt-0.5">期待您的宝贵意见，助我们不断优化养老服务体验。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 反馈表单卡片 -->
        <div class="bg-white/90 backdrop-blur p-6 rounded-2xl shadow-xl space-y-4 border border-white/50">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-800">填写反馈与建议</span>
                <span class="text-[10px] text-slate-400">提交后可在管理后台查看</span>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">反馈类型</label>
                    <select id="fb-type" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                        <option value="功能异常">功能异常 / 报错</option>
                        <option value="体验优化">页面交互与体验优化</option>
                        <option value="业务建议">养老业务及理财产品建议</option>
                        <option value="其他意见">其他意见</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">详细描述</label>
                    <textarea id="fb-content" rows="4" placeholder="请详细描述您遇到的问题或宝贵建议..." class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl text-sm focus:outline-none focus:border-blue-500 resize-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">联系方式 (选填)</label>
                    <input type="text" id="fb-contact" placeholder="请输入您的手机号或邮箱，方便我们与您联系" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="pt-2">
                <button onclick="submitFeedback()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm font-bold transition shadow-sm">
                    提交反馈
                </button>
            </div>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台意见反馈模块 &copy; 2026
    </div>

    <script>
    function submitFeedback() {
        const type = document.getElementById('fb-type').value;
        const content = document.getElementById('fb-content').value.trim();
        const contact = document.getElementById('fb-contact').value.trim();

        if (!content) {
            alert('请输入反馈的详细描述内容！');
            return;
        }

        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'submit_feedback', type: type, content: content, contact: contact })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('意见反馈提交成功！已同步至管理后台。');
                document.getElementById('fb-content').value = '';
                document.getElementById('fb-contact').value = '';
            } else {
                alert('提交失败：' + data.message);
            }
        });
    }
    </script>
</body>
</html>
<?php
header("Content-Type: text/html; charset=UTF-8");

$dbFile = 'chat_data.json';

// 初始化或读取数据
function loadChatData($file) {
    if (!file_exists($file)) {
        $initial = [
            'status' => 'ai',
            'messages' => []
        ];
        file_put_contents($file, json_encode($initial, JSON_UNESCAPED_UNICODE));
        return $initial;
    }
    return json_decode(file_get_contents($file), true);
}

// 处理用户发起的 AJAX 请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    // 1. 获取最新消息与状态
    if ($action === 'get_messages') {
        $data = loadChatData($dbFile);
        echo json_encode($data);
        exit;
    }

    // 2. 用户发送消息
    if ($action === 'send_message') {
        $userMessage = trim($input['message'] ?? '');
        if (empty($userMessage)) {
            exit;
        }

        $data = loadChatData($dbFile);

        // 记录用户消息
        $data['messages'][] = [
            'sender' => 'user',
            'name' => '您',
            'id' => '',
            'text' => $userMessage,
            'time' => date('H:i:s')
        ];

        // 检查当前是否为人工接管状态
        if (isset($data['status']) && $data['status'] === 'human') {
            // 人工接管中：AI 不说话，只保存用户消息，等待后台客服回复
            file_put_contents($dbFile, json_encode($data, JSON_UNESCAPED_UNICODE));
            echo json_encode(['status' => 'human', 'reply' => '']);
            exit;
        }

        // AI 托管状态：调用大模型 API 获取回复
        file_put_contents($dbFile, json_encode($data, JSON_UNESCAPED_UNICODE));

        $apiKey = "sk-tq6rrIkarDRWAUZffZwr0KF2LFaCROqwobsaHy0gY0pVoyvi"; 
        $host = "api.hcnsec.cn";
        $path = "/v1/chat/completions";

        $apiData = [
            "model" => "DeepSeek-V4-Flash",
            "messages" => [
                [
                    "role" => "system", 
                    "content" => "你现在是一家养老服务平台的资深人工客服代表。请用温柔、耐心、专业、人性化的语气回答用户的问题，绝对不要透露你是人工智能或大语言模型，说话要像真正的真人客服一样自然。"
                ],
                [
                    "role" => "user",
                    "content" => $userMessage
                ]
            ],
            "temperature" => 0.7
        ];

        $payload = json_encode($apiData);
        $fp = @fsockopen("ssl://" . $host, 443, $errno, $errstr, 15);
        
        $replyText = "当前咨询人数较多，请您稍候再试。";
        if ($fp) {
            $out = "POST " . $path . " HTTP/1.1\r\n";
            $out .= "Host: " . $host . "\r\n";
            $out .= "Authorization: Bearer " . $apiKey . "\r\n";
            $out .= "Content-Type: application/json\r\n";
            $out .= "Content-Length: " . strlen($payload) . "\r\n";
            $out .= "Connection: Close\r\n\r\n";
            $out .= $payload;

            fwrite($fp, $out);
            $response = "";
            while (!feof($fp)) {
                $response .= fgets($fp, 128);
            }
            fclose($fp);

            $parts = explode("\r\n\r\n", $response, 2);
            $body = $parts[1] ?? $response;
            $jsonRes = json_decode($body, true);

            if (isset($jsonRes['choices'][0]['message']['content'])) {
                $replyText = $jsonRes['choices'][0]['message']['content'];
            }
        }

        // 重新加载数据并追加 AI 回复
        $data = loadChatData($dbFile);
        $currentName = $input['agent_name'] ?? '小美';
        $currentEmpId = $input['agent_id'] ?? '80006';

        $data['messages'][] = [
            'sender' => 'agent',
            'name' => $currentName,
            'id' => $currentEmpId,
            'text' => $replyText,
            'time' => date('H:i:s')
        ];
        file_put_contents($dbFile, json_encode($data, JSON_UNESCAPED_UNICODE));

        echo json_encode(['status' => 'ai', 'reply' => $replyText, 'name' => $currentName, 'id' => $currentEmpId]);
        exit;
    }
    exit;
}

// 每次打开随机生成客服名字与工号 (工号格式为 80***)
$names = ['小美', '小雅', '小涵', '欣欣', '晓晴', '悦悦', '佳佳', '依依'];
$randomName = $names[array_rand($names)];
$randomEmpId = '80' . str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>在线客服 - 养老服务平台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(90deg, #9be9ff, #ffacd2, #5b85d2, #2c4271);
            background-attachment: fixed;
            min-height: 100vh;
        }
        .card-shadow { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="pb-20 text-slate-800">

    <!-- 顶部导航栏 -->
    <div class="sticky top-0 bg-white/85 backdrop-blur-md border-b border-slate-100 px-4 py-3 flex items-center justify-between z-50 max-w-md mx-auto">
        <a href="../index.php" class="text-blue-600 font-bold flex items-center text-sm">
            ❮ 返回首页
        </a>
        <h1 class="text-base font-bold text-slate-800">在线客服 (<span id="nav-agent-name"><?php echo $randomName; ?></span>)</h1>
        <div class="w-12"></div>
    </div>

    <!-- 主体聊天区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 状态提示栏 -->
        <div class="bg-blue-50 border border-blue-100 p-3 rounded-2xl text-xs text-blue-700 flex items-center justify-between">
            <span>当前为您服务的客服：<strong><span id="txt-agent-name"><?php echo $randomName; ?></span>（工号 <span id="txt-agent-id"><?php echo $randomEmpId; ?></span>）</strong></span>
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        </div>

        <!-- 聊天对话框 -->
        <div id="chat-container" class="bg-white p-4 rounded-2xl card-shadow space-y-4 border border-slate-100 h-96 overflow-y-auto">
            
            <!-- 客服欢迎语 -->
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shrink-0">客服</div>
                <div class="bg-slate-100 p-3 rounded-2xl rounded-tl-none text-xs text-slate-800 leading-relaxed max-w-[80%]">
                    您好，我是<span class="welcome-name"><?php echo $randomName; ?></span>（工号 <span class="welcome-id"><?php echo $randomEmpId; ?></span>），很高兴为您服务！请问有什么可以帮您的？
                </div>
            </div>

        </div>

        <!-- 底部输入框 -->
        <div class="bg-white p-3 rounded-2xl card-shadow flex items-center space-x-2 border border-slate-100">
            <input type="text" id="user-input" placeholder="输入要咨询的内容..." class="flex-1 bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl text-xs focus:outline-none focus:border-blue-500" onkeypress="if(event.key === 'Enter') sendMessage();">
            <button onclick="sendMessage()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow shrink-0">
                发送
            </button>
        </div>

    </div>

    <script>
    const agentName = "<?php echo $randomName; ?>";
    const agentId = "<?php echo $randomEmpId; ?>";

    // 渲染聊天记录
    function renderChat(messages) {
        const container = document.getElementById('chat-container');
        if (!messages || messages.length === 0) return;
        
        let html = '';
        messages.forEach(msg => {
            if (msg.sender === 'user') {
                html += `
                    <div class="flex items-start space-x-3 justify-end">
                        <div class="bg-blue-600 text-white p-3 rounded-2xl rounded-tr-none text-xs leading-relaxed max-w-[80%]">${msg.text}</div>
                        <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">您</div>
                    </div>
                `;
            } else {
                html += `
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shrink-0">客服</div>
                        <div class="bg-slate-100 p-3 rounded-2xl rounded-tl-none text-xs text-slate-800 leading-relaxed max-w-[80%]">${msg.text}</div>
                    </div>
                `;
            }
        });
        container.innerHTML = html;
        container.scrollTop = container.scrollHeight;
    }

    // 轮询获取后台同步的消息
    function pollMessages() {
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_messages' })
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.messages) {
                renderChat(data.messages);
            }
        });
    }

    // 用户发送消息
    function sendMessage() {
        const inputField = document.getElementById('user-input');
        const text = inputField.value.trim();
        if(!text) return;

        inputField.value = '';

        // 立即向后端提交
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                action: 'send_message', 
                message: text,
                agent_name: agentName,
                agent_id: agentId
            })
        })
        .then(res => res.json())
        .then(data => {
            pollMessages();
        })
        .catch(err => {
            console.error("发送失败");
        });
    }

    // 每隔 2 秒自动同步一次后台（实现人工接入时实时看到客服回复）
    setInterval(pollMessages, 2000);
    pollMessages();
    </script>

</body>
</html>
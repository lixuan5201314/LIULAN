<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>实名认证专区 - 养老服务平台</title>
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
                <h1 class="text-lg font-bold text-blue-600">实名认证中心</h1>
                <p class="text-xs text-slate-500 mt-0.5">完成身份核验，保障您的养老账户资金安全与权益。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 认证表单卡片 -->
        <div class="bg-white/90 backdrop-blur p-6 rounded-2xl shadow-xl space-y-4 border border-white/50">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-bold text-slate-800">请填写您的真实身份信息</span>
                <span id="status-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">未认证</span>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">真实姓名</label>
                    <input type="text" id="real-name" placeholder="请输入身份证上的真实姓名" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">身份证号码</label>
                    <input type="text" id="id-card" placeholder="请输入18位居民身份证号码" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">手机号码</label>
                    <input type="text" id="phone" placeholder="请输入当前使用的手机号" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="pt-2">
                <button onclick="submitAuth()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm font-bold transition shadow-sm">
                    提交实名认证
                </button>
            </div>

            <p class="text-[10px] text-slate-400 text-center leading-relaxed">
                提示：内测通道输入 123 可快速体验认证通过效果。
            </p>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台安全认证中心 &copy; 2026 | 严格遵守国家信息安全保护标准
    </div>

    <script>
    function submitAuth() {
        const name = document.getElementById('real-name').value.trim();
        const idCard = document.getElementById('id-card').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const badge = document.getElementById('status-badge');

        if (name === '123' && idCard === '123' && phone === '123') {
            badge.className = "px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700";
            badge.innerText = "认证成功";
            alert('实名认证成功！欢迎使用内测通道。');
        } else {
            badge.className = "px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700";
            badge.innerText = "网络错误";
            alert('网络错误：连接联网身份核验系统超时，请稍后再试。');
        }
    }
    </script>
</body>
</html>
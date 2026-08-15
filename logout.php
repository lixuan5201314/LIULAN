<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>安全退出 - 养老服务平台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(90deg, #9be9ff, #ffacd2, #5b85d2, #2c4271); background-attachment: fixed; min-height: 100vh; }
    </style>
</head>
<body class="p-4 sm:p-6 text-slate-800 flex flex-col justify-between min-h-screen">

    <div class="max-w-md w-full mx-auto space-y-4 mt-12">
        <!-- 顶部导航栏 / 标题卡片 -->
        <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-blue-600">账号安全退出</h1>
                <p class="text-xs text-slate-500 mt-0.5">正在清除当前会话，保障您的账户与资产安全。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 退出确认卡片 -->
        <div class="bg-white/90 backdrop-blur p-6 rounded-2xl shadow-xl space-y-5 border border-white/50 text-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto text-2xl font-bold shadow-inner">
                🔒
            </div>

            <div class="space-y-1.5">
                <h2 class="text-sm font-bold text-slate-800">您确定要退出当前登录账号吗？</h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    退出后，您的账号登录状态及本地缓存会话将被安全清除。如需继续办理养老业务，请重新登录。
                </p>
            </div>

            <div class="space-y-2.5 pt-2">
                <button onclick="executeLogout()" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl text-xs font-bold transition shadow-sm">
                    确认安全退出
                </button>
                <a href="../index.php" class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-xl text-xs font-bold transition shadow-sm">
                    取消并返回
                </a>
            </div>

            <div id="logout-status" class="text-[11px] text-slate-400 pt-1 hidden">
                正在清理登录凭证，即将返回首页...
            </div>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台安全中心 &copy; 2026 | 严格保护用户隐私与会话安全
    </div>

    <script>
    function executeLogout() {
        // 清除前端缓存的登录信息、Token 或业务状态
        localStorage.clear();
        sessionStorage.clear();

        // 显示退出提示
        const statusDiv = document.getElementById('logout-status');
        statusDiv.classList.remove('hidden');

        // 延迟 1.5 秒后自动跳转至首页
        setTimeout(() => {
            window.location.href = '../index.php';
        }, 1200);
    }
    </script>
</body>
</html>
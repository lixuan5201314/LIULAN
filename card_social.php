<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>社保卡详情 - 养老服务平台</title>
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
    <div class="sticky top-0 bg-white/80 backdrop-blur-md border-b border-slate-100 px-4 py-3 flex items-center justify-between z-50 max-w-md mx-auto">
        <a href="../index.html" class="text-blue-600 font-bold flex items-center text-sm">
            ❮ 返回首页
        </a>
        <h1 class="text-base font-bold text-slate-800">社保卡详情</h1>
        <div class="w-12"></div>
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 银行卡展示卡片 -->
        <div class="bg-gradient-to-r from-orange-500 to-amber-600 p-6 rounded-2xl text-white shadow-xl space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs bg-white/20 px-2.5 py-1 rounded-full font-medium">社会保障</span>
                <span class="text-xs text-white/80">状态：正常</span>
            </div>
            <div>
                <p class="text-xs text-white/80 mb-1">中华人民共和国社会保障卡</p>
                <p class="text-lg font-mono font-bold tracking-wider">**** **** **** 6688</p>
            </div>
        </div>

        <!-- 详细信息与操作 -->
        <div class="bg-white p-5 rounded-2xl card-shadow space-y-4 border border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 border-l-4 border-orange-500 pl-2">账户管理操作</h3>
            
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-600">金融账户余额</span>
                    <span class="font-bold text-slate-900">￥ 18,920.00</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-600">社保账户状态</span>
                    <span class="font-semibold text-emerald-600">正常参保中</span>
                </div>
            </div>

            <div class="pt-2 space-y-2">
                <button onclick="alert('社保卡密码修改申请已提交，请按提示操作！')" class="w-full py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl text-xs transition shadow">
                    修改社保密码
                </button>
                <button onclick="confirm('社保卡关联重要社会保障权益，确定要挂失/解绑吗？') ? alert('挂失申请已受理！') : ''" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-red-600 font-bold rounded-xl text-xs transition">
                    挂失 / 解除绑定
                </button>
            </div>
        </div>

    </div>

</body>
</html>
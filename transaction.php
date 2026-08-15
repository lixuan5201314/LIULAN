<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>交易明细 - 养老服务平台</title>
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
        <h1 class="text-base font-bold text-slate-800">交易明细</h1>
        <div class="w-12"></div>
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 筛选栏 -->
        <div class="bg-white p-3 rounded-2xl card-shadow flex justify-between items-center text-xs text-slate-600 border border-slate-100">
            <span class="font-medium text-slate-800">本月交易记录 (2026年8月)</span>
            <button onclick="alert('筛选功能：可按时间或交易类型查询AI写的这个信息我也不确定')" class="bg-slate-100 px-3 py-1.5 rounded-xl font-medium text-blue-600 hover:bg-slate-200 transition">筛选 ▾</button>
        </div>

        <!-- 交易列表 -->
        <div class="bg-white rounded-2xl card-shadow divide-y divide-slate-100 border border-slate-100 overflow-hidden">
            
            <!-- 交易项 1 -->
            <div class="p-4 flex justify-between items-center hover:bg-slate-50 transition">
                <div class="space-y-1">
                    <p class="text-sm font-bold text-slate-800">养老金发放补贴</p>
                    <p class="text-xs text-slate-400">08-02 09:30 · 财政代发</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-emerald-600">+￥3,200.00</p>
                    <p class="text-xs text-slate-400">交易成功</p>
                </div>
            </div>

            <!-- 交易项 2 -->
            <div class="p-4 flex justify-between items-center hover:bg-slate-50 transition">
                <div class="space-y-1">
                    <p class="text-sm font-bold text-slate-800">社区食堂消费</p>
                    <p class="text-xs text-slate-400">08-01 12:15 · 快捷联名卡</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-800">-￥24.50</p>
                    <p class="text-xs text-slate-400">交易成功</p>
                </div>
            </div>

            <!-- 交易项 3 -->
            <div class="p-4 flex justify-between items-center hover:bg-slate-50 transition">
                <div class="space-y-1">
                    <p class="text-sm font-bold text-slate-800">医保定点药房购药</p>
                    <p class="text-xs text-slate-400">07-28 15:40 · 社保卡金融账户</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-800">-￥108.00</p>
                    <p class="text-xs text-slate-400">交易成功</p>
                </div>
            </div>

            <!-- 交易项 4 -->
            <div class="p-4 flex justify-between items-center hover:bg-slate-50 transition">
                <div class="space-y-1">
                    <p class="text-sm font-bold text-slate-800">高龄津贴补助</p>
                    <p class="text-xs text-slate-400">07-15 10:00 · 公务/福利卡</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-emerald-600">+￥500.00</p>
                    <p class="text-xs text-slate-400">交易成功</p>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
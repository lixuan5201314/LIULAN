<?php
// 页面编码与基础设置
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老储蓄专区 - 养老服务平台</title>
    <!-- 引入 Tailwind CSS CDN -->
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
        <a href="../index.php" class="text-blue-600 font-bold flex items-center text-sm">
            ❮ 返回首页
        </a>
        <h1 class="text-base font-bold text-slate-800">养老储蓄专区</h1>
        <div class="w-12"></div> <!-- 占位平衡布局 -->
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 头部大卡片 -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-2xl text-white shadow-xl">
            <span class="inline-block bg-white/20 text-xs px-2.5 py-1 rounded-full mb-3 font-medium">专属存款产品</span>
            <h2 class="text-xl font-bold mb-2">个人养老金定期存款</h2>
            <p class="text-xs text-white/80 leading-relaxed">安全稳健、保本保息，享受专属利率与国家税收优惠。</p>
        </div>

        <!-- 产品列表 -->
        <div class="space-y-3">
            
            <!-- 产品 1 -->
            <div class="bg-white p-5 rounded-2xl card-shadow space-y-3 border border-slate-100">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-slate-900 text-sm">整存整取 3年期</span>
                    <span class="text-xs bg-red-50 text-red-600 px-2 py-0.5 rounded font-medium">热销推荐</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-slate-400">参考利率 (年化)</p>
                        <p class="text-xl font-extrabold text-red-500 mt-0.5">2.35%</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-400">起存金额</p>
                        <p class="text-sm font-semibold text-slate-700">1,000 元起</p>
                    </div>
                </div>
                <button onclick="alert('已成功预约该养老储蓄产品！')" class="w-full mt-2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition shadow">
                    立即存入
                </button>
            </div>

            <!-- 产品 2 -->
            <div class="bg-white p-5 rounded-2xl card-shadow space-y-3 border border-slate-100">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-slate-900 text-sm">整存整取 5年期</span>
                    <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded font-medium">长期增值</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-slate-400">参考利率 (年化)</p>
                        <p class="text-xl font-extrabold text-red-500 mt-0.5">2.40%</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-400">起存金额</p>
                        <p class="text-sm font-semibold text-slate-700">1,000 元起</p>
                    </div>
                </div>
                <button onclick="alert('已成功预约该养老储蓄产品！')" class="w-full mt-2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition shadow">
                    立即存入
                </button>
            </div>

        </div>

    </div>

</body>
</html>
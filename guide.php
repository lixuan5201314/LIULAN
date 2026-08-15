<?php
// 页面编码与基础设置
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>服务指南 - 养老服务平台</title>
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
        <h1 class="text-base font-bold text-slate-800">服务指南</h1>
        <div class="w-12"></div> <!-- 占位平衡布局 -->
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 头部大卡片 -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-2xl text-white shadow-xl">
            <span class="inline-block bg-white/20 text-xs px-2.5 py-1 rounded-full mb-3 font-medium">办事指引</span>
            <h2 class="text-xl font-bold mb-2">个人养老金全流程服务指南</h2>
            <p class="text-xs text-white/80 leading-relaxed">为您提供从账户开立、资金缴存、产品选购到待遇领取的一站式操作指引。</p>
        </div>

        <!-- 指南列表 -->
        <div class="space-y-3">
            <div class="bg-white p-5 rounded-2xl card-shadow space-y-2 border border-slate-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">1</div>
                    <span class="font-bold text-slate-900 text-sm">如何开立个人养老金账户？</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed pl-8">
                    您可通过本平台“网点预约”前往线下办理，或通过国家社会保险公共服务平台及电子社保卡等线上入口绑定本行储蓄卡开立。
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl card-shadow space-y-2 border border-slate-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">2</div>
                    <span class="font-bold text-slate-900 text-sm">如何进行资金缴存与税优申报？</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed pl-8">
                    每年可缴存最高12,000元。缴存后可在个人所得税APP中填报扣除信息，享受当年的综合所得个税税前扣除。
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl card-shadow space-y-2 border border-slate-100">
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">3</div>
                    <span class="font-bold text-slate-900 text-sm">养老金在什么条件下可以领取？</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed pl-8">
                    达到领取基本养老金年龄、完全丧失劳动能力、出国（境）定居，或者符合国家规定的其他情形时，可以按月、分次或一次性领取个人养老金。
                </p>
            </div>
        </div>

    </div>

</body>
</html>
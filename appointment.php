<?php
// 页面编码与基础设置
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>网点预约 - 养老服务平台</title>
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
        <h1 class="text-base font-bold text-slate-800">网点预约</h1>
        <div class="w-12"></div> <!-- 占位平衡布局 -->
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 头部大卡片 -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-2xl text-white shadow-xl">
            <span class="inline-block bg-white/20 text-xs px-2.5 py-1 rounded-full mb-3 font-medium">便捷服务</span>
            <h2 class="text-xl font-bold mb-2">线下营业网点优先预约</h2>
            <p class="text-xs text-white/80 leading-relaxed">提前预约办理个人养老金开户、提取及各类专属银行业务，免去排队烦恼。</p>
        </div>

        <!-- 预约表单区域 -->
        <div class="bg-white p-5 rounded-2xl card-shadow space-y-4 border border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 border-l-4 border-blue-600 pl-2">填写预约信息</h3>
            
            <form onsubmit="event.preventDefault(); alert('预约提交成功！我们将以短信通知您。'); window.location.href='../index.php';" class="space-y-3 text-sm">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">预约网点</label>
                    <select class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:border-blue-500">
                        <option>***什么***什么***什么</option>
                        <option>***什么***什么***什么</option>
                        <option>***什么***什么***什么</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">办理业务类型</label>
                    <select class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:border-blue-500">
                        <option>个人养老金资金账户开户</option>
                        <option>养老储蓄及理财业务咨询</option>
                        <option>社保卡/借记卡升级办理</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">预约日期</label>
                    <input type="date" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:border-blue-500" value="2026-08-03">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">联系电话</label>
                    <input type="tel" placeholder="请输入您的手机号" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:border-blue-500">
                </div>

                <button type="submit" class="w-full mt-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm transition shadow-lg">
                    确认提交预约
                </button>
            </form>
        </div>

    </div>

</body>
</html>
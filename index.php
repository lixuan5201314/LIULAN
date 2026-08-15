<?php
// 页面编码与基础设置
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老服务平台</title>
    <!-- 引入 Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(90deg, #9be9ff, #ffacd2, #5b85d2, #2c4271);
            background-attachment: fixed;
            min-height: 100vh;
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .card-hover {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-hover:hover { box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15); }
        
        .card-hover::before {
            content: '';
            position: absolute;
            top: var(--y, 0px);
            left: var(--x, 0px);
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            transition: width 0.3s, height 0.3s;
            pointer-events: none;
        }
        .card-hover:hover::before { width: 300px; height: 300px; }
        
        #nav-slider { transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); }
        
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: 100; align-items: center; justify-content: center; }
        .modal-overlay.active { display: flex; }
    </style>
</head>
<body class="pb-32">

    <!-- 首页模块 -->
    <div id="page-home" class="tab-content active p-4 max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-5 tracking-tight text-white drop-shadow-md">养老服务</h1>
        
        <div class="card-hover bg-gradient-to-r from-blue-500 to-indigo-600 p-6 rounded-2xl mb-6 cursor-pointer" onclick="window.location.href='123/saving.php'">
            <p class="text-sm text-white/80 mb-1">最新政策</p>
            <p class="text-lg font-bold text-white">个人养老金储蓄优惠政策</p>
        </div>
        
        <h2 class="text-lg font-semibold mb-3 text-white drop-shadow">核心业务</h2>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div onclick="window.location.href='123/appointment.php'" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">网点预约</div>
            <div onclick="window.location.href='123/guide.php'" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">服务指南</div>
            <div onclick="showModal()" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">银行卡管理</div>
            <div onclick="window.location.href='123/transaction.php'" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">交易明细</div>
            <div onclick="window.location.href='123/service.php'" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">联系人工</div>
            <div onclick="window.location.href='123/notice.php'" class="card-hover bg-white p-6 rounded-2xl cursor-pointer text-center">最新公告</div>
        </div>
    </div>

    <!-- 金融产品模块 -->
    <div id="page-products" class="tab-content p-4 max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-5 tracking-tight text-white drop-shadow-md">金融产品</h1>
        <div class="space-y-4">
            <div onclick="window.location.href='123/product_saving.php'" class="card-hover bg-white p-5 rounded-2xl cursor-pointer flex justify-between"><span>养老储蓄</span><span>❯</span></div>
            <div onclick="window.location.href='123/product_finance.php'" class="card-hover bg-white p-5 rounded-2xl cursor-pointer flex justify-between"><span>养老理财</span><span>❯</span></div>
            <div onclick="window.location.href='123/product_pension.php'" class="card-hover bg-white p-5 rounded-2xl cursor-pointer flex justify-between"><span>养老金账户</span><span>❯</span></div>
            <div onclick="window.location.href='123/product_insurance.php'" class="card-hover bg-white p-5 rounded-2xl cursor-pointer flex justify-between"><span>养老保险</span><span>❯</span></div>
            <div onclick="window.location.href='123/product_credit.php'" class="card-hover bg-white p-5 rounded-2xl cursor-pointer flex justify-between"><span>养老信贷</span><span>❯</span></div>
        </div>
    </div>

    <!-- 我的账户模块 -->
    <div id="page-profile" class="tab-content p-4 max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-5 tracking-tight text-white drop-shadow-md">我的账户</h1>
        <div class="bg-white rounded-2xl overflow-hidden shadow">
            <div onclick="window.location.href='123/privacy.php'" class="card-hover p-5 border-b cursor-pointer flex justify-between">隐私政策<span>❯</span></div>
            <div onclick="window.location.href='123/feedback.php'" class="card-hover p-5 border-b cursor-pointer flex justify-between">意见反馈<span>❯</span></div>
            <div onclick="window.location.href='123/auth.php'" class="card-hover p-5 border-b cursor-pointer flex justify-between">实名认证<span>❯</span></div>
            <div onclick="window.location.href='123/logout.php'" class="card-hover p-5 text-red-500 cursor-pointer">退出登录</div>
        </div>
    </div>

    <!-- 弹窗 -->
    <div id="modal-card" class="modal-overlay">
        <div class="bg-white w-64 rounded-lg p-4 border border-slate-300">
            <h3 class="text-base font-bold mb-4 text-center">选择业务</h3>
            <div class="space-y-2">
                <button onclick="window.location.href='123/card_debit.php'" class="w-full py-2 border border-slate-200 rounded text-sm hover:bg-slate-50">借记卡</button>
                <button onclick="window.location.href='123/card_social.php'" class="w-full py-2 border border-slate-200 rounded text-sm hover:bg-slate-50">社保卡</button>
                <button onclick="window.location.href='123/card_gov.php'" class="w-full py-2 border border-slate-200 rounded text-sm hover:bg-slate-50">公务卡</button>
                <button onclick="closeModal()" class="w-full py-2 mt-2 text-slate-500 text-sm">取消</button>
            </div>
        </div>
    </div>

    <!-- 导航栏 -->
    <nav class="fixed bottom-6 left-6 right-6 mx-auto max-w-[280px] bg-slate-900 text-white rounded-full z-50 flex items-center p-2 h-16">
        <div id="nav-slider" class="absolute bg-blue-400 rounded-full h-12 w-[30%] translate-x-1"></div>
        <button onclick="switchTab(0, 'home')" class="flex-1 text-sm font-bold z-10">首页</button>
        <button onclick="switchTab(1, 'products')" class="flex-1 text-sm font-bold z-10">理财</button>
        <button onclick="switchTab(2, 'profile')" class="flex-1 text-sm font-bold z-10">我的</button>
    </nav>

    <script>
        document.querySelectorAll('.card-hover').forEach(card => {
            card.onmousemove = e => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--x', e.clientX - rect.left + 'px');
                card.style.setProperty('--y', e.clientY - rect.top + 'px');
            }
        });
        function showModal() { document.getElementById('modal-card').classList.add('active'); }
        function closeModal() { document.getElementById('modal-card').classList.remove('active'); }
        function switchTab(index, pageId) {
            const slider = document.getElementById('nav-slider');
            slider.style.transform = `translateX(${index * 115}%)`;
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.getElementById('page-' + pageId).classList.add('active');
        }
    </script>
</body> 
</html>
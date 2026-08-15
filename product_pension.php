<?php
header("Content-Type: text/html; charset=UTF-8");

// 模拟个人养老金账户数据
$accountInfo = [
    'accountNo' => '6222****************8888',
    'status' => '正常缴存',
    'balance' => '12,580.00',
    'totalDeposit' => '12,000.00',
    'totalIncome' => '580.00',
    'taxSavingLimit' => '12,000.00',
    'usedTaxLimit' => '12,000.00'
];

$records = [
    ['date' => '2026-01-15', 'type' => '年度缴存', 'amount' => '+12,000.00', 'status' => '缴存成功'],
    ['date' => '2025-12-20', 'type' => '理财收益结转', 'amount' => '+320.00', 'status' => '已到账'],
    ['date' => '2025-06-10', 'type' => '理财收益结转', 'amount' => '+260.00', 'status' => '已到账']
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老金账户 - 养老服务平台</title>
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
                <h1 class="text-lg font-bold text-blue-600">个人养老金账户</h1>
                <p class="text-xs text-slate-500 mt-0.5">管理您的政策性养老账户，尊享税优政策与稳健增值。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 账户资产卡片 -->
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-6 rounded-2xl shadow-xl space-y-4">
            <div class="flex items-center justify-between text-xs text-blue-100">
                <span>账号: <?php echo $accountInfo['accountNo']; ?></span>
                <span class="px-2.5 py-0.5 rounded-full bg-blue-500/50 text-white font-bold"><?php echo $accountInfo['status']; ?></span>
            </div>
            <div>
                <span class="text-xs text-blue-200 block">账户总资产 (元)</span>
                <span class="text-3xl font-extrabold tracking-tight">¥ <?php echo $accountInfo['balance']; ?></span>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-blue-500/40 text-xs">
                <div>
                    <span class="text-blue-200 block">累计缴存总额</span>
                    <span class="font-bold text-sm">¥ <?php echo $accountInfo['totalDeposit']; ?></span>
                </div>
                <div>
                    <span class="text-blue-200 block">累计实现收益</span>
                    <span class="font-bold text-sm text-emerald-300">¥ <?php echo $accountInfo['totalIncome']; ?></span>
                </div>
            </div>
        </div>

        <!-- 功能快捷操作与税优提示 -->
        <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl space-y-3 border border-white/50">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-bold text-slate-800">当年个人养老金税优额度</h2>
                    <p class="text-[10px] text-slate-400 mt-0.5">年度限额 12,000 元，可按规定享受个税递延扣除</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold text-blue-600">已缴 12,000 / 额度 12,000</span>
                </div>
            </div>
            <div class="flex space-x-2 pt-2">
                <button onclick="alert('即将跳转至账户自主缴存与转账页面')" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-xs font-bold transition shadow-sm">
                    立即缴存
                </button>
                <button onclick="alert('即将下载本年度个人养老金税优凭证')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                    下载税优凭证
                </button>
            </div>
        </div>

        <!-- 近期资金明细 -->
        <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl space-y-3 border border-white/50">
            <h2 class="text-xs font-bold text-slate-800 border-b border-slate-100 pb-2">近期账户变动明细</h2>
            <div class="space-y-2">
                <?php foreach ($records as $r): ?>
                <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-50 last:border-0">
                    <div>
                        <span class="font-bold text-slate-800 block"><?php echo $r['type']; ?></span>
                        <span class="text-[10px] text-slate-400"><?php echo $r['date']; ?></span>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-emerald-600 block"><?php echo $r['amount']; ?></span>
                        <span class="text-[10px] text-slate-400"><?php echo $r['status']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台个人养老金管理系统 &copy; 2026 | 资金安全由合作商业银行托管
    </div>

</body>
</html>
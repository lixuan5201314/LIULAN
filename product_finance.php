<?php
header("Content-Type: text/html; charset=UTF-8");

// 模拟养老理财产品数据
$products = [
    [
        'id' => 1,
        'name' => '安颐稳健养老理财 1号',
        'term' => '365天封闭期',
        'rate' => '3.85%',
        'risk' => '低风险 (R1)',
        'start' => '1,000元起购',
        'desc' => '精选优质固收类资产，主打本金稳健、收益平稳，适合长期养老规划。'
    ],
    [
        'id' => 2,
        'name' => '福满家长效颐养理财 2号',
        'term' => '730天封闭期',
        'rate' => '4.20%',
        'risk' => '中低风险 (R2)',
        'start' => '10,000元起购',
        'desc' => '配置优质国债与金融债，兼顾长期增值需求，匹配中老年稳健投资偏好。'
    ],
    [
        'id' => 3,
        'name' => '颐年金账户尊享养老产品',
        'term' => '随时申购 / 定期分红',
        'rate' => '3.50% - 4.00%',
        'risk' => '稳健型',
        'start' => '500元起购',
        'desc' => '流动性与收益兼顾，支持按月领取分红，满足日常养老现金流管理。'
    ]
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老理财专区 - 养老服务平台</title>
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
                <h1 class="text-lg font-bold text-blue-600">稳健养老理财专区</h1>
                <p class="text-xs text-slate-500 mt-0.5">精选安全稳健的长期养老金融资产，护航无忧晚年。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 理财产品列表 -->
        <div class="space-y-3">
            <?php foreach ($products as $p): ?>
            <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl space-y-3 border border-white/50">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 mb-1"><?php echo $p['risk']; ?></span>
                        <h2 class="text-sm font-bold text-slate-800"><?php echo $p['name']; ?></h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">业绩比较基准</span>
                        <span class="text-lg font-extrabold text-red-500"><?php echo $p['rate']; ?></span>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed"><?php echo $p['desc']; ?></p>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                    <div>
                        <span class="mr-3">期限: <strong><?php echo $p['term']; ?></strong></span>
                        <span>起点: <strong><?php echo $p['start']; ?></strong></span>
                    </div>
                    <button onclick="alert('即将跳转至产品详情与风险测评签约页面：<?php echo $p['name']; ?>')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                        立即申购
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 底部版权或提示 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台金融理财模块 &copy; 2026 | 理财非存款，投资需谨慎
    </div>

</body>
</html>
<?php
header("Content-Type: text/html; charset=UTF-8");

// 模拟养老信贷产品数据
$credits = [
    [
        'id' => 1,
        'name' => '孝老安居房屋抵押贷款',
        'type' => '房产养老信贷',
        'limit' => '最高 300 万元',
        'rate' => '年化 3.45% 起',
        'term' => '最长 10 年期',
        'desc' => '专为中老年家庭改善居住环境、医疗周转或居家养老设计的长周期信贷方案，审批快捷、还款方式灵活。'
    ],
    [
        'id' => 2,
        'name' => '银发无忧消费信贷',
        'type' => '综合消费信用贷',
        'limit' => '最高 30 万元',
        'rate' => '年化 4.20% 起',
        'term' => '最长 3 年期',
        'desc' => '无需抵押的纯信用贷款产品，支持康养旅游、大额医疗、适老化家居改造等多元养老生活消费需求。'
    ],
    [
        'id' => 3,
        'name' => '智慧医养专项尊享贷',
        'type' => '医疗与护理专项贷',
        'limit' => '最高 50 万元',
        'rate' => '年化 3.85% 起',
        'term' => '最长 5 年期',
        'desc' => '定向用于入住高端养老院、支付长期护理费用及大病医疗费用的专项信贷支持，享受财政或机构贴息优待。'
    ]
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老信贷专区 - 养老服务平台</title>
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
                <h1 class="text-lg font-bold text-blue-600">养老信贷与资金支持专区</h1>
                <p class="text-xs text-slate-500 mt-0.5">满足银发群体多元化资金周转与高品质养老生活需求。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 养老信贷产品列表 -->
        <div class="space-y-3">
            <?php foreach ($credits as $item): ?>
            <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl space-y-3 border border-white/50">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 mb-1"><?php echo $item['type']; ?></span>
                        <h2 class="text-sm font-bold text-slate-800"><?php echo $item['name']; ?></h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">参考利率</span>
                        <span class="text-sm font-extrabold text-red-500"><?php echo $item['rate']; ?></span>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed"><?php echo $item['desc']; ?></p>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                    <div>
                        <span class="mr-3">额度: <strong class="text-slate-700"><?php echo $item['limit']; ?></strong></span>
                        <span>期限: <strong class="text-slate-700"><?php echo $item['term']; ?></strong></span>
                    </div>
                    <button onclick="alert('即将跳转至额度测算与信贷申请页面：<?php echo $item['name']; ?>')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                        申请额度
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台信贷支持中心 &copy; 2026 | 信贷产品由正规金融机构提供，贷款须按期还款
    </div>

</body>
</html>
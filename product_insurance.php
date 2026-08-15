<?php
header("Content-Type: text/html; charset=UTF-8");

// 模拟养老保险产品数据
$insurances = [
    [
        'id' => 1,
        'name' => '安康福寿养老年金保险',
        'type' => '商业养老险',
        'target' => '适合 45-75周岁人群',
        'benefit' => '保证领取20年 / 终身按月领',
        'desc' => '专为银发群体打造的商业养老年金险，交费灵活，到期后按月稳定领取养老年金，乐享品质晚年。'
    ],
    [
        'id' => 2,
        'name' => '长护无忧专属长期护理保险',
        'type' => '失能护理保障',
        'target' => '适合 30-70周岁人群',
        'benefit' => '覆盖专业护理与失能补贴',
        'desc' => '针对老年人高发失能风险提供专属保障，涵盖居家护理、机构护理费用报销与日常照护津贴。'
    ],
    [
        'id' => 3,
        'name' => '夕阳红银发综合意外医疗险',
        'type' => '意外医疗险',
        'target' => '适合 50-80周岁人群',
        'benefit' => '含骨折津贴及门急诊医疗报销',
        'desc' => '专为老年人日常出行及居家安全设计，投保门槛低，涵盖意外骨折、摔伤医疗及住院津贴。'
    ]
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>养老保险专区 - 养老服务平台</title>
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
                <h1 class="text-lg font-bold text-blue-600">养老保险与保障专区</h1>
                <p class="text-xs text-slate-500 mt-0.5">全面抵御晚年健康与失能风险，给长辈稳稳的守护。</p>
            </div>
            <a href="../index.php" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shrink-0 shadow-sm">返回首页</a>
        </div>

        <!-- 养老保险产品列表 -->
        <div class="space-y-3">
            <?php foreach ($insurances as $item): ?>
            <div class="bg-white/90 backdrop-blur p-5 rounded-2xl shadow-xl space-y-3 border border-white/50">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-600 mb-1"><?php echo $item['type']; ?></span>
                        <h2 class="text-sm font-bold text-slate-800"><?php echo $item['name']; ?></h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">核心保障</span>
                        <span class="text-xs font-bold text-blue-600"><?php echo $item['benefit']; ?></span>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed"><?php echo $item['desc']; ?></p>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                    <div>
                        <span>投保对象: <strong><?php echo $item['target']; ?></strong></span>
                    </div>
                    <button onclick="alert('即将跳转至保险测算与健康告知页面：<?php echo $item['name']; ?>')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                        立即测算
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 底部版权说明 -->
    <div class="text-center text-[10px] text-white/80 py-4 mt-6">
        养老服务平台保险保障模块 &copy; 2026 | 保险产品由合规保险机构承保
    </div>

</body>
</html>
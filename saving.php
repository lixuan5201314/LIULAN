<?php
// 页面编码与基础设置
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>个人养老金储蓄优惠政策 - 养老服务平台</title>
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
        <h1 class="text-base font-bold text-slate-800">政策详情</h1>
        <div class="w-12"></div> <!-- 占位平衡布局 -->
    </div>

    <!-- 主体内容区 -->
    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <!-- 头部大卡片 -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-2xl text-white shadow-xl">
            <span class="inline-block bg-white/20 text-xs px-2.5 py-1 rounded-full mb-3 font-medium">国家惠民政策</span>
            <h2 class="text-xl font-bold mb-2">个人养老金储蓄税收及利率优惠</h2>
            <p class="text-xs text-white/80 leading-relaxed">享受多重税收递延优惠与专属存款利率，为您的晚年生活保驾护航。</p>
        </div>

        <!-- 政策核心亮点 -->
        <div class="bg-white p-5 rounded-2xl card-shadow space-y-4">
            <h3 class="text-sm font-bold text-slate-900 border-l-4 border-blue-600 pl-2">核心政策亮点</h3>
            
            <div class="space-y-3 text-sm">
                <div class="flex items-start space-x-3 bg-blue-50/50 p-3 rounded-xl">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</div>
                    <div>
                        <p class="font-semibold text-slate-800">每年最高 12,000 元额度</p>
                        <p class="text-xs text-slate-500 mt-0.5">参加人每年缴纳个人养老金的上限为12000元，可依据国家规定自主按年或按次缴纳。</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 bg-blue-50/50 p-3 rounded-xl">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</div>
                    <div>
                        <p class="font-semibold text-slate-800">递延纳税，享受税收优惠</p>
                        <p class="text-xs text-slate-500 mt-0.5">在缴费环节，计入综合所得或经营所得后全额扣除；投资环节免征税；领取环节减按3%征收个人所得税。</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 bg-blue-50/50 p-3 rounded-xl">
                    <div class="bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</div>
                    <div>
                        <p class="font-semibold text-slate-800">特定专属存款保障</p>
                        <p class="text-xs text-slate-500 mt-0.5">纳入个人养老金产品目录的储蓄存款，具备安全性高、保本保息、利率略高于普通定期存款的优势。</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 参与条件说明 -->
        <div class="bg-white p-5 rounded-2xl card-shadow space-y-3">
            <h3 class="text-sm font-bold text-slate-900 border-l-4 border-blue-600 pl-2">谁可以参与？</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                在中国境内参加城镇职工基本养老保险或者城乡居民基本养老保险的劳动者，都可以通过国家社会保险公共服务平台、电子社保卡等全国统一线上服务入口或者符合规定的商业银行，开立个人养老金账户并参与储蓄。
            </p>
        </div>

        <!-- 底部操作按钮 -->
        <div class="pt-2">
            <button onclick="alert('已为您跳转至储蓄开户引导页'); window.location.href='product_saving.php';" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition text-sm">
                立即办理养老储蓄
            </button>
        </div>

    </div>

</body>
</html>
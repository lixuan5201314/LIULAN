<?php
header("Content-Type: text/html; charset=UTF-8");

$noticeFile = 'notice_data.json';
$notices = [];
if (file_exists($noticeFile)) {
    $notices = json_decode(file_get_contents($noticeFile), true) ?: [];
}

$detailId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$currentNotice = null;
if ($detailId > 0) {
    foreach ($notices as $n) {
        if ($n['id'] === $detailId) {
            $currentNotice = $n;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>系统公告 - 养老服务平台</title>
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

    <div class="sticky top-0 bg-white/85 backdrop-blur-md border-b border-slate-100 px-4 py-3 flex items-center justify-between z-50 max-w-md mx-auto">
        <?php if ($detailId > 0): ?>
            <a href="notice.php" class="text-blue-600 font-bold flex items-center text-sm">❮ 返回列表</a>
        <?php else: ?>
            <a href="../index.php" class="text-blue-600 font-bold flex items-center text-sm">❮ 返回首页</a>
        <?php endif; ?>
        <h1 class="text-base font-bold text-slate-800"><?php echo $detailId > 0 ? '公告详情' : '平台公告列表'; ?></h1>
        <div class="w-12"></div>
    </div>

    <div class="p-4 max-w-md mx-auto space-y-4">
        
        <?php if ($detailId > 0 && $currentNotice): ?>
            <div class="bg-white p-5 rounded-2xl card-shadow space-y-4 border border-slate-100">
                <div class="border-b border-slate-100 pb-3">
                    <span class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold">重要通知</span>
                    <h2 class="text-base font-bold text-slate-800 mt-2"><?php echo htmlspecialchars($currentNotice['title']); ?></h2>
                    <p class="text-[11px] text-slate-400 mt-1">发布时间：<?php echo htmlspecialchars($currentNotice['date']); ?></p>
                </div>
                <div class="text-xs text-slate-600 space-y-3 leading-relaxed">
                    <p>尊敬的用户及家属：</p>
                    <div class="whitespace-pre-line"><?php echo nl2br(htmlspecialchars($currentNotice['content'])); ?></div>
                </div>
                <div class="pt-4 border-t border-slate-100 text-right">
                    <span class="text-xs font-bold text-slate-500">养老服务平台运营团队</span>
                </div>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php if (empty($notices)): ?>
                    <div class="bg-white p-6 rounded-2xl text-center text-xs text-slate-400 card-shadow">暂无最新公告</div>
                <?php else: ?>
                    <?php foreach ($notices as $n): ?>
                        <a href="notice.php?id=<?php echo $n['id']; ?>" class="block bg-white p-4 rounded-2xl card-shadow border border-slate-100 hover:border-blue-300 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold">通知</span>
                                <span class="text-[10px] text-slate-400"><?php echo htmlspecialchars($n['date']); ?></span>
                            </div>
                            <h2 class="text-sm font-bold text-slate-800 mt-1"><?php echo htmlspecialchars($n['title']); ?></h2>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?php echo htmlspecialchars($n['content']); ?></p>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
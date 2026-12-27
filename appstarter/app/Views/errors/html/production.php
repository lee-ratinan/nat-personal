<?php
/**
 * The site broke (500). Anything may be what broke, so this page uses plain PHP and static files only:
 * no lang(), base_url(), config() or shared menus.
 */
$texts = [
    'en'      => ['Ratinan Lee', 'This page isn’t loading right now', 'Home', 'Not responding (500)', 'Something went wrong on the server, not on your device. Try again in a few minutes.', 'Try again'],
    'th'      => ['รตินันท์ ลี', 'หน้านี้โหลดไม่ได้ในขณะนี้', 'หน้าแรก', 'ไม่ตอบสนอง (500)', 'เซิร์ฟเวอร์ขัดข้อง ไม่ได้เกิดจากอุปกรณ์ของคุณ โปรดลองอีกครั้งในอีกสักครู่', 'ลองอีกครั้ง'],
    'ja'      => ['力川栄欽', '現在このページを表示できません', 'ホーム', '応答なし（500）', 'サーバー側で問題が発生しました。お使いの端末の問題ではありません。数分後にもう一度お試しください。', 'もう一度試す'],
    'zh-TW'   => ['李榮欽', '目前無法載入此頁面', '首頁', '沒有回應（500）', '伺服器發生問題，並非您的裝置所致。請於幾分鐘後再試一次。', '再試一次'],
    'en-Shaw' => ['·𐑮𐑳𐑑𐑦𐑯𐑳𐑯 𐑤𐑰', '𐑞𐑦𐑕 𐑐𐑱𐑡 𐑦𐑟𐑩𐑯𐑑 𐑤𐑴𐑛𐑦𐑙 𐑮𐑲𐑑 𐑯𐑬', '𐑣𐑴𐑥', '𐑯𐑪𐑑 𐑮𐑦𐑕𐑐𐑪𐑯𐑛𐑦𐑙 (500)', '𐑕𐑳𐑥𐑔𐑦𐑙 𐑢𐑧𐑯𐑑 𐑮𐑪𐑙 𐑪𐑯 𐑞 𐑕𐑻𐑝𐑼, 𐑯𐑪𐑑 𐑪𐑯 𐑘𐑹 𐑛𐑦𐑝𐑲𐑕. 𐑑𐑮𐑲 𐑩𐑜𐑱𐑯 𐑦𐑯 𐑩 𐑓𐑿 𐑥𐑦𐑯𐑦𐑑𐑕.', '𐑑𐑮𐑲 𐑩𐑜𐑱𐑯'],
];
$path   = mb_scrub(rawurldecode(strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 'UTF-8');
$locale = explode('/', $path)[1] ?? '';
if (!isset($texts[$locale])) { // no language in the address: the browser's first choice, or English
    $locale = ['th' => 'th', 'ja' => 'ja', 'zh' => 'zh-TW'][strtolower(substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '', 0, 2))] ?? 'en';
}
[$name, $title, $home, $stop, $help, $retry] = $texts[$locale];
?>
<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="robots" content="noindex">
    <title><?= $title ?> - <?= $name ?></title>
    <link href="/assets/img/favicon.png" rel="icon">
    <?php include dirname(__DIR__, 2) . '/_fonts.php'; ?>
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/minimal.min.css?v=<?= @filemtime(FCPATH . 'assets/css/minimal.min.css') ?>" rel="stylesheet">
    <script>
        function applySystemTheme(e) {
            document.documentElement.setAttribute('data-bs-theme', e.matches ? 'dark' : 'light');
        }
        const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        applySystemTheme(colorSchemeQuery);
        colorSchemeQuery.addEventListener('change', applySystemTheme);
    </script>
</head>
<body class="<?= $locale ?>">
<div class="page page-narrow">
    <div class="topbar"><a class="site-name" href="/<?= $locale ?>"><?= $name ?></a></div>

    <main class="error-page">
        <h1><?= $title ?></h1>
        <ul class="error-line is-down">
            <li><a href="/<?= $locale ?>"><?= $home ?></a></li>
            <li><?= htmlspecialchars(mb_strimwidth($path, 0, 80, '…', 'UTF-8')) ?><small><?= $stop ?></small></li>
        </ul>
        <p><?= $help ?></p>
        <a class="error-retry" href=""><?= $retry ?></a>
    </main>
</div>
</body>
</html>

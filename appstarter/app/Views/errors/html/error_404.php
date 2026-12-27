<?php
/* Page not found; error_400.php uses it too, with its own $texts. No route may have matched, so the language comes from the address when it has one */
$texts ??= 'not-found';
$request = service('request');
$path    = mb_scrub(rawurldecode(strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 'UTF-8');
$first   = explode('/', $path)[1] ?? '';
if (in_array($first, config('App')->supportedLocales, true)) {
    $request->setLocale($first);
}
$locale = $request->getLocale();
$slug   = 'home'; // the language menu leads to the home page: this address is missing in every language
$views  = dirname(__DIR__, 2);
?>
<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="robots" content="noindex">
    <title><?= lang('Home.' . $texts . '.title') ?> - <?= lang('Home.system.website-name') ?></title>
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <?php include $views . '/_fonts.php'; ?>
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/minimal.min.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/minimal.min.css') ?>" rel="stylesheet">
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
    <?php include $views . '/_top_menu.php'; ?>

    <main class="error-page">
        <h1><?= lang('Home.' . $texts . '.title') ?></h1>
        <ul class="error-line is-lost">
            <li><a href="<?= base_url($locale) ?>"><?= lang('Home.sections.home.title') ?></a></li>
            <li><?= esc(mb_strimwidth($path, 0, 80, '…', 'UTF-8')) ?><small><?= lang('Home.' . $texts . '.stop') ?></small></li>
        </ul>
        <p><?= lang('Home.' . $texts . '.help') ?></p>
        <form class="blog-search" role="search" action="<?= base_url($locale . '/blog') ?>">
            <label for="blog-q" class="visually-hidden"><?= lang('Home.not-found.search') ?></label>
            <input type="search" id="blog-q" name="q" required>
            <button type="submit"><?= lang('Home.not-found.search') ?></button>
        </form>
        <?php if (ENVIRONMENT !== 'production') : ?>
            <p class="muted"><small><?= nl2br(esc($message)) ?></small></p>
        <?php endif; ?>
    </main>

    <footer class="page-foot">
        <?php include $views . '/_footer_menu.php'; ?>
    </footer>
</div>
</body>
</html>

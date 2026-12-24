<?php
/**
 * Google Fonts for the pages that use minimal.css; the matching font-family rules are in that file.
 * $locale defaults to English (the games). $extraFonts: families to load on top of the locale's own.
 */
$fonts = [
    'en'      => ['Noto+Serif:ital,wght@0,400;0,700;1,400', 'Oswald:wght@200..700'],
    'th'      => ['Noto+Sans+Thai:wdth,wght@87.5,300;87.5,500;87.5,700', 'Sarabun:ital,wght@0,400;0,700;1,400'],
    'zh-TW'   => ['Noto+Sans+TC:wght@300..700'],
    'ja'      => ['Noto+Sans+JP:wght@300..700'],
    'en-Shaw' => ['Noto+Sans+Shavian:wght@400'],
];
$families = array_merge($fonts[$locale ?? 'en'] ?? $fonts['en'], $extraFonts ?? []);
?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=<?= implode('&amp;family=', $families) ?>&amp;display=swap" rel="stylesheet">

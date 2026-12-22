<?php
$menu_pages = [
    ''                => lang('Home.sections.home.title'),
    'personal-life'   => lang('Home.system.pages.personal-life'),
    'portfolio'       => lang('Home.sections.portfolio.title'),
    // 'writing'      => lang('Writing.title'),
    'blog'            => lang('Home.system.pages.blog'),
    'calendar'        => lang('Home.calendar'),
    'business-card'   => lang('BusinessCard.title'),
    'certifications'  => lang('Certifications.title'),
    'game'            => lang('Home.game'),
];
?>
<style>
    .footer-links a {
        color: #444;
        margin-right: 10px;
        text-decoration: none;
    }
    .footer-links a:hover {
        color: #888;
    }
</style>
<div class="row">
    <nav class="col-12 footer-links" aria-label="Pages">
        <p>
            <?php foreach ($menu_pages as $path => $label) : ?>
                <a href="<?= base_url('game' == $path ? '/game' : rtrim($locale . '/' . $path, '/')) ?>"<?= $path == $slug ? ' aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </p>
    </nav>
</div>

<?php
$new_since = strtotime('-90 days midnight');
$badges    = array_filter(certification_rows(), fn($cert) => !empty($cert['badge_image']));
?>
<div class="badge-head">
    <h2 id="badges-title"><?= lang('Certifications.badges') ?> <span class="wish-count"><?= count($badges) ?></span></h2>
    <a href="https://www.credly.com/users/ratinanlee" target="_blank" rel="noopener"><?= lang('Certifications.credly-profile') ?><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
</div>
<div class="cert-slider">
<ul class="cert-badges" aria-labelledby="badges-title">
    <?php foreach ($badges as $cert) : ?>
        <?php
        // "advanced" is set by hand; otherwise a badge earned in the last 90 days is "new"
        $tag = $cert['badge_tag'] ?? (strtotime($cert['completed_date']) >= $new_since ? 'new' : null);
        ?>
        <li class="cert-badge">
            <a href="<?= $cert['badge_link'] ?>" target="_blank" rel="noopener">
                <img src="<?= base_url('assets/img/certifications/' . $cert['badge_image']) ?>" alt="" loading="lazy"/>
                <span class="cert-name"><?= preg_replace('/\s*\(.*$/', '', $cert['certification_title']) ?></span>
                <span class="cert-meta"><?= $cert['institution_code'] ?><br /><?= format_date([$cert['completed_date']], $locale) ?></span>
            </a>
            <?php if ($tag) : ?>
                <span class="cert-tag cert-tag-<?= $tag ?>"><?= lang('Home.' . $tag) ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
<!-- the ink segment on the line shows how far along the row you are, like the menus and tabs -->
<div class="cert-nav" hidden>
    <div class="cert-track" aria-hidden="true"><span></span></div>
    <button type="button" data-step="-1" aria-label="<?= lang('Home.previous') ?>"></button>
    <button type="button" data-step="1" aria-label="<?= lang('Home.next') ?>"></button>
</div>
</div>
<?php include "_slider.php"; ?>

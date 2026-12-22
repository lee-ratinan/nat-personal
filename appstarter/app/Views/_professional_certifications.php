<?php
$new_since = strtotime('-90 days midnight');
?>
<ul class="cert-badges">
    <?php foreach (certification_rows() as $cert) : ?>
        <?php if (empty($cert['badge_image'])) continue; ?>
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
<style>
    /* fallbacks keep this readable on pages that don't load minimal.css */
    .cert-badges { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem 1.5rem; }
    .cert-badge { position: relative; text-align: center; flex: 0 0 9.5rem; }
    .cert-badge a { display: block; color: inherit; text-decoration: none; }
    .cert-badge img { display: block; width: 7.5rem; height: 7.5rem; object-fit: contain; margin: 0 auto .875rem; transition: transform .2s ease; }
    .cert-badge a:hover img { transform: translateY(-3px); }
    .cert-badge a:hover .cert-name { color: var(--seal, #2b4c7e); }
    .cert-name { display: block; font-size: .875rem; font-weight: 500; line-height: 1.35; }
    .cert-meta { display: block; font-size: .75rem; color: var(--muted, #888); margin-top: .25rem; }
    .cert-tag { position: absolute; top: 0; right: 0; font-size: .6875rem; font-weight: 500; line-height: 1.4; padding: .15em .6em; border-radius: 999px; border: 1px solid var(--seal, #2b4c7e); }
    .cert-tag-new { background: var(--flag, #a4453b); border-color: var(--flag, #a4453b); color: var(--paper, #fff); }
    .cert-tag-advanced { background: var(--paper, #fff); color: var(--seal, #2b4c7e); }
    @media (max-width: 480px) { .cert-badges { gap: 1.5rem 1rem; } .cert-badge { flex-basis: calc(50% - .5rem); } }
    @media (prefers-reduced-motion: reduce) { .cert-badge img { transition: none; } }
</style>

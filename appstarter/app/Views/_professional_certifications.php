<?php
$new_since = strtotime('-90 days midnight');
?>
<div class="cert-slider">
<ul class="cert-badges" aria-label="<?= lang('Certifications.badges') ?>">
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
<!-- the ink segment on the line shows how far along the row you are, like the menus and tabs -->
<div class="cert-nav" hidden>
    <div class="cert-track" aria-hidden="true"><span></span></div>
    <button type="button" data-step="-1" aria-label="<?= lang('Home.previous') ?>"></button>
    <button type="button" data-step="1" aria-label="<?= lang('Home.next') ?>"></button>
</div>
</div>
<script>
    (() => {
        const slider = document.currentScript.previousElementSibling;
        const row = slider.querySelector('.cert-badges');
        const nav = slider.querySelector('.cert-nav');
        const mark = nav.querySelector('.cert-track span');
        const update = () => {
            const max = row.scrollWidth - row.clientWidth;
            nav.hidden = max < 2;
            const atStart = row.scrollLeft < 2, atEnd = row.scrollLeft > max - 2;
            row.classList.toggle('more-before', !atStart);
            row.classList.toggle('more-after', !atEnd);
            mark.style.width = 100 * row.clientWidth / row.scrollWidth + '%';
            mark.style.left = 100 * row.scrollLeft / row.scrollWidth + '%';
            // aria-disabled, not disabled: the button keeps keyboard focus at the end of the row
            nav.querySelector('[data-step="-1"]').setAttribute('aria-disabled', atStart);
            nav.querySelector('[data-step="1"]').setAttribute('aria-disabled', atEnd);
        };
        nav.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (button) row.scrollBy({ left: button.dataset.step * row.clientWidth * .8 });
        });
        row.addEventListener('scroll', update, { passive: true });
        new ResizeObserver(update).observe(row); // also fires when the portfolio tab holding it is opened
    })();
</script>
<style>
    /* fallbacks keep this readable on pages that don't load minimal.css */
    /* padding keeps the hover lift and focus ring from being clipped */
    .cert-badges { --fade-l: 0px; --fade-r: 0px; list-style: none; margin: 0 -.25rem; padding: .375rem .25rem; display: flex; gap: 1.5rem; overflow-x: auto; overscroll-behavior-x: contain; scroll-snap-type: x proximity; scroll-padding: 0 1.75rem; scrollbar-width: none; -webkit-mask-image: linear-gradient(to right, transparent, #000 var(--fade-l), #000 calc(100% - var(--fade-r)), transparent); mask-image: linear-gradient(to right, transparent, #000 var(--fade-l), #000 calc(100% - var(--fade-r)), transparent); }
    .cert-badges::-webkit-scrollbar { display: none; }
    .cert-badges.more-before { --fade-l: 1.5rem; }
    .cert-badges.more-after { --fade-r: 2rem; }
    .cert-badge { position: relative; text-align: center; flex: 0 0 9.5rem; scroll-snap-align: start; }
    .cert-nav { display: flex; align-items: center; gap: .25rem; margin-top: 1.25rem; }
    .cert-nav[hidden] { display: none; }
    .cert-track { position: relative; flex: 1; height: 1px; margin-right: 1rem; background: var(--line, #ddd); }
    .cert-track span { position: absolute; top: -1px; height: 2px; background: var(--ink, currentColor); }
    .cert-nav button { width: 2.75rem; height: 2.75rem; padding: 0; border: 0; border-radius: 50%; background: none; color: var(--ink, inherit); }
    .cert-nav button:hover { background: var(--tint, transparent); }
    .cert-nav button::before { content: ""; display: inline-block; width: .55rem; height: .55rem; border: solid currentColor; border-width: 1.5px 1.5px 0 0; transform: translateX(-.15rem) rotate(45deg); }
    .cert-nav button[data-step="-1"]::before { transform: translateX(.15rem) rotate(-135deg); }
    .cert-nav button[aria-disabled="true"] { opacity: .3; cursor: default; background: none; }
    .cert-badge a { display: block; color: inherit; text-decoration: none; }
    .cert-badge img { display: block; width: 7.5rem; height: 7.5rem; object-fit: contain; margin: 0 auto .875rem; transition: transform .2s ease; }
    .cert-badge a:hover img { transform: translateY(-3px); }
    .cert-badge a:hover .cert-name { color: var(--seal, #2b4c7e); }
    .cert-name { display: block; font-size: .875rem; font-weight: 500; line-height: 1.35; }
    .cert-meta { display: block; font-size: .75rem; color: var(--muted, #888); margin-top: .25rem; }
    .cert-tag { position: absolute; top: 0; right: 0; font-size: .6875rem; font-weight: 500; line-height: 1.4; padding: .15em .6em; border-radius: 999px; border: 1px solid var(--seal, #2b4c7e); }
    .cert-tag-new { background: var(--flag, #a4453b); border-color: var(--flag, #a4453b); color: var(--paper, #fff); }
    .cert-tag-advanced { background: var(--paper, #fff); color: var(--seal, #2b4c7e); }
    @media (max-width: 480px) { .cert-badges { gap: 1rem; } .cert-badge { flex-basis: 8.5rem; } }
    @media (prefers-reduced-motion: no-preference) { .cert-badges { scroll-behavior: smooth; } }
    @media (prefers-reduced-motion: reduce) { .cert-badge img { transition: none; } }
</style>

<!-- PSM AIE -->
<?php
$cert_list = [
    [
        'psm-aie.webp', 'PSM - AI Essentials', 'Scrum.org', '2026-09-26',
        'https://www.credly.com/badges/d2b2a635-20b1-461f-9ddb-fc60f9bc1127'
    ],
    [
        'psm-i.webp', 'PSM I', 'Scrum.org', '2024-10-02',
        'https://www.credly.com/badges/18359323-27a9-417f-a721-dc02a450bf11'
    ],
    [
        'psm-ii.webp', 'PSM II', 'Scrum.org', '2024-11-17',
        'https://www.credly.com/badges/ce16e50d-4345-4a90-ad02-a447f259ebec', 'advanced'
    ],
    [
        'pspo-i.webp', 'PSPO I', 'Scrum.org', '2024-10-16',
        'https://www.credly.com/badges/d818bb6f-393f-4b04-9bb2-9c98547dd066'
    ],
    [
        'pspo-ii.webp', 'PSPO II', 'Scrum.org', '2025-02-05',
        'https://www.credly.com/badges/45b01461-905e-4fe1-8357-00ca88e4b810', 'advanced'
    ],
    [
        'csm.webp', 'CSM', 'Scrum Alliance', '2025-02-09',
        'https://www.scrumalliance.org/members/1729850'
    ],
    [
        'google_pe.webp', 'Google Prompting Essentials', 'Google', '2026-12-21',
        'https://www.credly.com/badges/d8a998c4-662c-487b-acce-a7d4a7f5cf15'
    ],
    [
        'google_pm.webp', 'Google Project Management', 'Google', '2024-09-06',
        'https://www.credly.com/badges/ae58262f-01ba-4886-b93d-4359646a8152'
    ],
    [
        'google_aie.webp', 'Google AI Essentials', 'Google', '2024-09-12',
        'https://www.credly.com/badges/143271c6-2815-40cb-a381-4f4e479f47b7'
    ],
    [
        'google_uxd.webp', 'Google UX Design', 'Google', '2024-09-24',
        'https://www.credly.com/badges/f668d4fd-1d12-4ac6-8aef-9e82e5893857'
    ],
    [
        'google_da.webp', 'Google Data Analytics', 'Google', '2024-10-10',
        'https://www.credly.com/badges/1ceac238-28ac-40d4-a92e-d4a52c4bd1e7'
    ],
    [
        'google_ai_cc.webp', 'Google AI for Content Creation', 'Google', '2026-12-21',
        'https://www.credly.com/badges/dacc0117-42a4-4a9f-b4aa-5b6fed0de795'
    ],
    [
        'google_ai_bsp.webp', 'Google AI for Brainstorming and Planning', 'Google', '2026-12-22',
        'https://www.credly.com/badges/86884aad-a56a-432f-bff2-c2e24bbb3aa1'
    ],
//    [
//        'google_ai_wc.webp', 'Google AI for Writing and Communicating', 'Google', '2026-12-22',
//        '#'
//    ],
//    [
//        'google_ai_ri.webp', 'Google AI for Research and Insights', 'Google', '2026-12-23',
//        '#'
//    ],
];
$new_since = strtotime('-90 days midnight');
?>
<ul class="cert-badges">
    <?php foreach ($cert_list as $list) : ?>
        <?php
        // "advanced" is set by hand; otherwise a badge earned in the last 90 days is "new"
        $tag = $list[5] ?? (strtotime($list[3]) >= $new_since ? 'new' : null);
        ?>
        <li class="cert-badge">
            <a href="<?= $list[4] ?>" target="_blank" rel="noopener">
                <img src="<?= base_url('assets/img/certifications/' . $list[0]) ?>" alt="" loading="lazy"/>
                <span class="cert-name"><?= $list[1] ?></span>
                <span class="cert-meta"><?= $list[2] ?><br /><?= format_date([$list[3]], $locale) ?></span>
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

<?php
/**
 * Little Things & Trivia. All the text is under 'trivia' in Language/xx/PersonalLife.php; a language without its own
 * version of a list shows the English one. To add a show or an artist, add it to the list there.
 */
// 24 x 24 line icons. Feather, wand, coffee, waves and leaf are from Lucide (ISC licence)
$icons = [
    'feather' => 'M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5zM16 8 2 22M17.5 15H9',
    'otter'   => 'M5 11a7 7 0 0 1 14 0v2.5a7 6.5 0 0 1-14 0zM6.1 7.2A2 2 0 1 1 8.8 4.8M17.9 7.2a2 2 0 1 0-2.7-2.4M9 10.5h.01M15 10.5h.01M10.7 13h2.6L12 14.5zM12 14.5v1.7M8 14.6l-5.5-.8M8 16.2l-5 1.4M16 14.6l5.5-.8M16 16.2l5 1.4',
    'wand'    => 'M15 4V2M15 16v-2M8 9h2M20 9h2M17.8 11.8 19 13M15 9h.01M17.8 6.2 19 5M3 21l9-9M12.2 6.2 11 5',
    'owl'     => 'M5 3.5c1.4 1.3 2.8 1.8 4 1.8h6c1.2 0 2.6-.5 4-1.8V14a7 7 0 0 1-14 0zM11.3 10.3a2.3 2.3 0 1 1-4.6 0 2.3 2.3 0 1 1 4.6 0M17.3 10.3a2.3 2.3 0 1 1-4.6 0 2.3 2.3 0 1 1 4.6 0M9 10.3h.01M15 10.3h.01M11 13.6l1 1.9 1-1.9',
    'chip'    => 'M8 6h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2zM10 10h4v4h-4zM9 6V3M15 6V3M9 21v-3M15 21v-3M6 9H3M6 15H3M21 9h-3M21 15h-3',
    'shield'  => 'M12 2.5 4.5 5.5V11c0 5 3.2 8.6 7.5 10.5 4.3-1.9 7.5-5.5 7.5-10.5V5.5zM12 7l1.2 3.3 3.3 1.2-3.3 1.2L12 16l-1.2-3.3-3.3-1.2 3.3-1.2z',
    'coffee'  => 'M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4zM6 2v2M10 2v2M14 2v2',
    'waves'   => 'M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1',
    'onigiri' => 'M9.4 4.6a3 3 0 0 1 5.2 0l6 10.8a3 3 0 0 1-2.6 4.6H6a3 3 0 0 1-2.6-4.6zM8.5 20v-5.5h7V20',
    'leaf'    => 'M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10zM2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12',
];
$icon  = fn(string $name): string => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $icons[$name] . '"/></svg>';
$text  = fn(string $key) => lang('PersonalLife.sections.trivia.' . $key);
$facts = [
    'harry-potter'  => ['house' => 'feather', 'patronus' => 'otter', 'wand' => 'wand'],
    'percy-jackson' => ['cabin' => 'owl'],
    'hunger-games'  => ['district' => 'chip'],
    'case-closed'   => ['organization' => 'shield'],
];
$lists = ['shows', 'anime', 'taiwanese', 'japanese', 'western', 'authors'];
$likes = ['coffee' => 'coffee', 'sea' => 'waves', 'japanese-food' => 'onigiri', 'green-tea' => 'leaf'];
?>
<section class="trivia" id="trivia">
    <h2><?= $text('heading') ?></h2>
    <div class="tracks">
        <?php foreach ($facts as $story => $details) : ?>
            <div class="track">
                <h3 class="track-name"><?= $text($story . '.name') ?></h3>
                <dl class="trivia-items">
                    <?php foreach ($details as $detail => $drawing) : ?>
                        <div class="trivia-item">
                            <dt><?= $icon($drawing) ?><?= $text($story . '.' . $detail . '.label') ?></dt>
                            <dd><?= $text($story . '.' . $detail . '.value') ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endforeach; ?>
        <?php foreach ($lists as $list) : ?>
            <div class="track">
                <h3 class="track-name" id="trivia-<?= $list ?>"><?= $text($list . '.name') ?></h3>
                <ul class="trivia-names" aria-labelledby="trivia-<?= $list ?>">
                    <?php foreach ($text($list . '.items') as $item) : ?>
                        <li><?= $item ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
        <div class="track">
            <h3 class="track-name" id="trivia-likes"><?= $text('likes.name') ?></h3>
            <ul class="trivia-items trivia-likes" aria-labelledby="trivia-likes">
                <?php foreach ($likes as $like => $drawing) : ?>
                    <li class="trivia-item"><?= $icon($drawing) ?><span><?= $text('likes.' . $like) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<?php
/**
 * The bucket list globe: one dot per activity and city, coloured by category. What is on it is in Config/Places.php.
 */
// 24 x 24 line icons, drawn in white on the category's colour. The leaf is from Lucide (ISC licence)
$icons = [
    'observatory'  => 'M12 2v4M7 10.5a5 4.5 0 0 1 10 0zM5.5 10.5h13M10 10.5 8.5 21.5M14 10.5l1.5 11M6 21.5h12',
    'bungee'       => 'M5 2.5h14M12 2.5c-3 1.6 3 3 0 4.6s3 3 0 4.6V16M8 20.5l4-4.5 4 4.5M13.7 20.3a1.7 1.7 0 1 1-3.4 0 1.7 1.7 0 1 1 3.4 0',
    'skydiving'    => 'M14 4.5a2 2 0 1 1-4 0 2 2 0 1 1 4 0M3.5 6.5 7 9.5h10l3.5-3M9.5 9.5v4L6 17M14.5 9.5v4L18 17M9 21.5V19M12 21.5V17M15 21.5V19',
    'archery'      => 'M16.5 14.5a7 7 0 1 1-7-7M12.5 14.5a3 3 0 1 1-3-3M9.5 14.5 18 6M18 6V3l3-1v2.5h1.5L21 8z',
    'surfing'      => 'M19 2.5C11.5 3.5 7 8.5 6 15c6.5-1 11.5-5 13-12.5zM19 2.5 6 15M2 20.5c1.7-1.5 3.3-1.5 5 0s3.3 1.5 5 0 3.3-1.5 5 0 3.3 1.5 5 0',
    'scuba'        => 'M6 10a4 4 0 0 1 8 0v9.5a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2zM10 6V3M7 3h7c4 0 5 2.5 5 5.5V13M17 13h4v3h-4zM6 14h8',
    'parasailing'  => 'M3 9.5a9 7 0 0 1 18 0c-1.5-1.3-3-1.3-4.5 0-1.5-1.3-3-1.3-4.5 0-1.5-1.3-3-1.3-4.5 0-1.5-1.3-3-1.3-4.5 0zM3 9.5l9 7 9-7M12 9.5V19M9.5 22l2.5-3 2.5 3',
    'snorkeling'   => 'M2.5 8h13v4.5a4 4 0 0 1-4 4c-1.5 0-1.5-2-2.5-2s-1 2-2.5 2a4 4 0 0 1-4-4zM20.5 2.5V16a4.5 4.5 0 0 1-4.5 4.5h-4',
    'climbing'     => 'M9.5 2.5H14a5 5 0 0 1 4.6 7l-4.2 9.6a4 4 0 0 1-7.7-1.6v-3M6.7 9.5V5.3a2.8 2.8 0 0 1 2.8-2.8M6.7 9.5l2.3 5',
    'bl'           => 'M9 21l-5.7-6a3.7 3.7 0 0 1 5.7-4.7 3.7 3.7 0 0 1 5.7 4.7zM17 10.5l-3.3-3.5a2.3 2.3 0 0 1 3.3-3.2 2.3 2.3 0 0 1 3.3 3.2z',
    'conan'        => 'M17.5 10a7.5 7.5 0 1 1-15 0 7.5 7.5 0 1 1 15 0M15.5 15.5l6 6M10 10 6.5 7.8v4.4zM10 10l3.5-2.2v4.4z',
    'shinkai'      => 'M10.5 17a3.5 3.5 0 1 1-7 0 3.5 3.5 0 1 1 7 0M7.5 10.5 15 3M10.5 12.5 21 2.5M13.5 16l7-6.5',
    'harry-potter' => 'M9.5 16.5a3.7 3.7 0 1 1-7.4 0 3.7 3.7 0 1 1 7.4 0M21.9 16.5a3.7 3.7 0 1 1-7.4 0 3.7 3.7 0 1 1 7.4 0M9.5 16c1.5-1.2 3.5-1.2 5 0M13 2l-3 4.5h4L11 11',
    'pride'        => 'M5 22V3M5 4h16l-3 5 3 5H5M5 7.3h14M5 10.7h14',
    'resort'       => 'M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10zM2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12',
    'beach'        => 'M3 12a9 9 0 0 1 18 0zM12 3v18M8 12c0-4 1.5-7 4-9 2.5 2 4 5 4 9M4 21h16',
    'onsen'        => 'M5.5 12C3.3 13 2 14.3 2 15.8 2 19 6.5 21.5 12 21.5s10-2.5 10-5.7c0-1.5-1.3-2.8-3.5-3.8M8 5c-1.5 2 1.5 4 0 6.5M12 2.5c-1.8 3 1.8 6 0 9.5M16 5c-1.5 2 1.5 4 0 6.5',
    'train'        => 'M12 2c-4 0-6.5 5-6.5 10v3.5a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3V12c0-5-2.5-10-6.5-10zM8.5 9.5h7M9 14.5h.01M15 14.5h.01M8.5 18.5l-2 3.5M15.5 18.5l2 3.5',
];
// These icons get one entry in the list under the map for all their activities; on the map each dot keeps its own title
$merged = [
    'bl'    => lang('PersonalLife.sections.bucket-list.bl'),
    'conan' => lang('PersonalLife.sections.trivia.case-closed.name'),
    'train' => lang('PersonalLife.sections.bucket-list.train'),
];
$entries = []; // the list under the map
$points  = [];
foreach ($bucket_map as $activity) {
    $title = $merged[$activity['icon']] ?? $activity['title'];
    $i     = array_search($title, array_column($entries, 'title'), true);
    if (false === $i) {
        $i         = count($entries);
        $entries[] = ['title' => $title] + $activity;
    }
    foreach ($activity['cities'] as $city) {
        $points[] = $city + ['activity' => $i, 'category' => $activity['category'], 'icon' => $activity['icon'], 'title' => $activity['title']];
    }
}
$all = lang('PersonalLife.sections.bucket-list.filters.all');
?>
<section id="bucket-map">
    <h2><?= lang('PersonalLife.sections.bucket-list.map') ?></h2>
    <div class="filters" role="group" aria-label="<?= lang('PersonalLife.sections.bucket-list.map') ?>">
        <button type="button" data-category="" aria-pressed="true"><?= $all ?> <span><?= count($entries) ?></span></button>
        <?php foreach (array_count_values(array_column($entries, 'category')) as $category => $count) : ?>
            <button type="button" data-category="<?= $category ?>" aria-pressed="false"><i aria-hidden="true"></i><?= lang('PersonalLife.sections.bucket-list.filters.' . $category) ?> <span><?= $count ?></span></button>
        <?php endforeach; ?>
    </div>
    <div class="travel-map" id="bucket-globe"></div>
    <ul class="trivia-items bucket-key">
        <?php foreach ($entries as $i => $activity) : ?>
            <li class="trivia-item" data-category="<?= $activity['category'] ?>">
                <button type="button" data-activity="<?= $i ?>" aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $icons[$activity['icon']] ?>"/></svg>
                    <?= esc($activity['title']) ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php include "_globe.php"; ?>
<script>
    (() => {
        const points = <?= json_encode($points, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>; // [{activity (its entry in the list), title, category, icon, city, years, latitude, longitude}, ...]
        const icons = <?= json_encode($icons) ?>;
        const section = document.getElementById('bucket-map');
        const map = document.getElementById('bucket-globe');
        const SIZE = 12; // radius of a dot, in pixels
        // Zoomed out, a city's categories sit side by side around it, so that none hides another
        const CORNERS = {observatory: [-12, -12], adventure: [12, -12], pilgrimage: [-12, 12], cultural: [12, 12], picked: [0, 0]};
        let chosen = ''; // category
        let picked = null; // the entry clicked in the list: it keeps its colour, the others turn grey
        let show = () => {}, focus = () => {}; // until the map is there

        const list = section.querySelector('.bucket-key');
        function pick(activity) {
            picked = activity;
            list.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', Number(b.dataset.activity) === picked));
            show();
            focus();
        }
        list.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (!button) return;
            const activity = Number(button.dataset.activity);
            pick(activity === picked ? null : activity); // a second click brings all the colours back
        });
        section.querySelector('.filters').addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (!button) return;
            chosen = button.dataset.category;
            section.querySelectorAll('.filters button').forEach((b) => b.setAttribute('aria-pressed', b === button));
            list.querySelectorAll('li').forEach((item) => { item.hidden = chosen && item.dataset.category !== chosen; });
            pick(null);
        });

        async function draw() {
            const {root, chart, world} = await Globe.create(map.id, 'worldHigh'); // the finer map: dots are read close up
            chart.get('zoomControl').homeButton.set('visible', true); // back to the whole world
            const css = (name) => am5.color(getComputedStyle(section).getPropertyValue(name).trim());
            const white = am5.color('#ffffff');
            const land = chart.series.push(am5map.MapPolygonSeries.new(root, {geoJSON: world, exclude: ['AQ']}));
            land.mapPolygons.template.setAll({fill: css('--line'), stroke: white, strokeWidth: 1, interactive: false});

            const SPREAD = .5; // of the full zoom: from here no more clusters, each city's dots form a ring around it
            const isClose = () => chart.get('zoomLevel', 1) >= chart.get('maxZoomLevel') * SPREAD;
            const corner = (key) => chosen ? [0, 0] : CORNERS[key];
            const place = (sprite, key, {ring}) => {
                const [dx, dy] = isClose() ? ring : corner(key);
                sprite.setAll({dx, dy});
            };
            const picture = (icon) => 'data:image/svg+xml,' + encodeURIComponent(
                `<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${icons[icon]}"/></svg>`);

            // One series per category, as only dots of the same category may form a cluster; the picked activity gets its own, on top
            const colours = {}; // set in show()
            const series = Object.fromEntries(Object.keys(CORNERS).map((key) => {
                const dots = chart.series.push(am5map.ClusteredPointSeries.new(root, {
                    latitudeField: 'latitude', longitudeField: 'longitude',
                    minDistance: 28, stopClusterZoom: SPREAD, scatterDistance: 0, // the ring does the scattering
                }));
                const disc = (settings) => am5.Circle.new(root, {radius: SIZE, fill: colours[key], stroke: white, strokeWidth: 1.5, ...settings});
                dots.bullets.push((root, _, dataItem) => {
                    const sprite = am5.Container.new(root, {});
                    sprite.children.push(disc({tooltipText: '[bold]{title}[/]\n{city}\n{years}'}));
                    sprite.children.push(am5.Picture.new(root, {
                        src: picture(dataItem.dataContext.icon), width: 16, height: 16, centerX: am5.p50, centerY: am5.p50, interactive: false,
                    }));
                    place(sprite, key, dataItem.dataContext);
                    return am5.Bullet.new(root, {sprite});
                });
                dots.set('clusteredBullet', (root, _, cluster) => {
                    const [dx, dy] = corner(key);
                    const sprite = am5.Container.new(root, {dx, dy, cursorOverStyle: 'pointer'});
                    sprite.children.push(disc());
                    sprite.children.push(am5.Label.new(root, {
                        text: '{value}', populateText: true, fill: white, fontSize: 13, fontWeight: '500',
                        centerX: am5.p50, centerY: am5.p50, paddingTop: 0, paddingRight: 0, paddingBottom: 0, paddingLeft: 0, interactive: false,
                    }));
                    sprite.events.on('click', () => {
                        const children = cluster.get('children');
                        const cities = new Set(children.map((child) => child.dataContext.city));
                        if (cities.size > 1) dots.zoomToCluster(cluster, true);
                        else dots.zoomToDataItem(children[0], chart.get('maxZoomLevel') * SPREAD * 1.2, true);
                    });
                    return am5.Bullet.new(root, {sprite});
                });
                return [key, dots];
            }));

            // City names, under the ring
            const names = chart.series.push(am5map.MapPointSeries.new(root, {latitudeField: 'latitude', longitudeField: 'longitude'}));
            names.bullets.push((root, _, dataItem) => am5.Bullet.new(root, {
                sprite: am5.Label.new(root, {
                    text: '{city}', populateText: true, fontSize: 13, fontWeight: '500', fill: am5.color('#1b2430'),
                    background: am5.RoundedRectangle.new(root, {fill: white, fillOpacity: .85}),
                    paddingTop: 1, paddingRight: 5, paddingBottom: 1, paddingLeft: 5,
                    centerX: am5.p50, dy: dataItem.dataContext.below, interactive: false,
                }),
            }));

            function spread() {
                Object.entries(series).forEach(([key, dots]) => dots.dataItems.forEach((item) => {
                    item.bullets?.forEach((bullet) => place(bullet.get('sprite'), key, item.dataContext));
                }));
                names.bulletsContainer.set('forceHidden', !isClose());
            }
            let wasClose = false;
            chart.on('zoomLevel', () => {
                if (isClose() !== wasClose) { wasClose = isClose(); spread(); }
            });

            show = () => {
                const cities = Object.values(Object.groupBy(points.filter((point) => !chosen || point.category === chosen), (point) => point.city));
                const placed = cities.flatMap((dots) => {
                    const radius = dots.length > 1 ? (SIZE + 1.5) / Math.sin(Math.PI / dots.length) : 0; // just enough for them not to touch
                    return dots.map((dot, i) => {
                        const angle = 2 * Math.PI * i / dots.length - Math.PI / 2;
                        return {...dot, ring: [radius * Math.cos(angle), radius * Math.sin(angle)], below: radius + SIZE + 5};
                    });
                });
                Object.entries(series).forEach(([key, dots]) => {
                    const mine = placed.filter((dot) => key === (dot.activity === picked ? 'picked' : dot.category));
                    colours[key] = css(mine.length && ('picked' === key || null === picked) ? '--' + mine[0].category : '--rest');
                    dots.data.setAll(mine); // draws the dots and clusters again, in the new colour
                });
                names.data.setAll([...new Map(placed.map((dot) => [dot.city, dot])).values()]);
            };

            // Turns and zooms the globe to fit every dot of the picked activity
            focus = () => {
                const cities = points.filter((point) => point.activity === picked);
                if (!cities.length) return; // nothing picked: stay where we are
                const radians = Math.PI / 180;
                const vectors = cities.map(({latitude, longitude}) => [
                    Math.cos(latitude * radians) * Math.cos(longitude * radians),
                    Math.cos(latitude * radians) * Math.sin(longitude * radians),
                    Math.sin(latitude * radians),
                ]);
                const sum = [0, 1, 2].map((axis) => vectors.reduce((total, vector) => total + vector[axis], 0));
                const length = Math.hypot(...sum);
                const longitude = Math.atan2(sum[1], sum[0]) / radians;
                const latitude = Math.asin(sum[2] / length) / radians;
                // from the middle to the farthest city
                const angle = Math.max(...vectors.map((vector) => Math.acos(Math.min(1, vector.reduce((total, value, axis) => total + value * sum[axis], 0) / length))));
                const half = Math.min(chart.width(), chart.height()) / 2; // also the radius of the globe at zoom level 1
                const closest = cities.length > 1 ? chart.get('maxZoomLevel') * SPREAD * 1.2 : 8; // one city: keep some land around it to recognise
                const level = angle < Math.PI / 2 ? Math.max(1, Math.min(closest, (half - 3 * SIZE) / (half * Math.sin(angle)))) : 1;
                chart.zoomToGeoPoint({longitude, latitude}, level, true, undefined, -longitude, -latitude);
            };
            show();
            spread();
            focus(); // picked while loading

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                land.mapPolygons.template.set('fill', css('--line'));
            });
        }

        Globe.whenNear(map, draw);
    })();
</script>

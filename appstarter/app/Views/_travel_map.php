<?php // The visited-places map on the personal life page. amCharts is free as long as its logo stays on the map. ?>
<script>
    (() => {
        const visited = <?= json_encode((object) $visited_regions) ?>; // {JP: ['JP-13', ...], SG: []}
        const names = <?= json_encode(array_combine(array_keys($visited_regions), array_map(fn($code) => lang('PersonalLife.country.' . $code), array_keys($visited_regions))) ?: new stdClass(), JSON_UNESCAPED_UNICODE) ?>;
        const airports = <?= json_encode($mapListAirports, JSON_UNESCAPED_UNICODE) ?>; // [{id, title, latitude, longitude}, ...]
        const routes = <?= json_encode($airRoutes) ?>; // [[airport id, airport id], ...]
        const cityStates = ['SG', 'HK', 'MO', 'MC', 'VA']; // one visit covers the whole place, so they get the region color
        const library = 'https://cdn.amcharts.com/lib/version/5.25.4/';
        const geodata = 'https://cdn.jsdelivr.net/npm/@amcharts/amcharts5-geodata@5.2.0/';
        const section = document.getElementById('travel-map');
        const regionList = section.querySelector('.map-regions');

        const loadScript = (file, integrity) => new Promise((resolve, reject) => {
            document.head.append(Object.assign(document.createElement('script'), {
                src: library + file, integrity, crossOrigin: 'anonymous', onload: resolve, onerror: reject,
            }));
        });
        const loadShapes = async (file) => {
            const response = await fetch(`${geodata}json/${file}.json`);
            if (!response.ok) throw new Error(`${file}: ${response.status}`);
            return response.json();
        };

        async function draw() {
            const [world, {default: countries}] = await Promise.all([
                loadShapes('worldLow'),
                import(`${geodata}data/countries2.js`), // which region file belongs to which country
                loadScript('index.js', 'sha384-wXLmDYwSrFkP2/qLJaAH38g/cMQESeLTlgZsLoBUB7o+ugsuxwjbbG8K5U1XzzNl')
                    .then(() => loadScript('map.js', 'sha384-4/cR8pg5+hBWHslRWa08Ks80cODOX6RcXJqu+8bYbzllBRBpswEUDRouaFMjeawx')),
            ]);

            const root = am5.Root.new('map', {tapToActivate: true}); // a swipe over the map still scrolls the page
            const grey = am5.color('#6b7380'); // zoom buttons, readable in both themes
            ['', 'Hover', 'Down', 'Active'].forEach((state) => root.interfaceColors.set('primaryButton' + state, grey));
            const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const chart = root.container.children.push(am5map.MapChart.new(root, {
                projection: am5map.geoOrthographic(), // a globe: drag to turn it
                rotationX: -115, rotationY: -15, homeRotationX: -115, homeRotationY: -15, // opens on East and Southeast Asia
                panX: 'rotateX', panY: 'rotateY', wheelX: 'none', wheelY: 'none',
                maxZoomLevel: 64, animationDuration: still ? 0 : 1000,
            }));
            chart.set('zoomControl', am5map.ZoomControl.new(root, {}));

            const css = (name) => am5.color(getComputedStyle(section).getPropertyValue(name).trim());
            const white = am5.color('#ffffff');
            const allSeries = [];
            const visitedColour = (id) => css(cityStates.includes(id) || visited[id.split('-')[0]].includes(id) ? '--visited-region' : '--visited');
            function paint(series) {
                series.mapPolygons.each((polygon) => {
                    const id = polygon.dataItem.get('id');
                    const country = id.split('-')[0];
                    const isVisited = country in visited;
                    polygon.setAll({
                        fill: isVisited ? visitedColour(id) : css('--line'),
                        interactive: isVisited,
                        cursorOverStyle: isVisited ? 'pointer' : 'default',
                        tooltipText: !isVisited ? '' : id === country ? names[id] : `{name}, ${names[country]}`,
                    });
                });
            }
            function addSeries(shapes, settings = {}) {
                const series = chart.series.push(am5map.MapPolygonSeries.new(root, {geoJSON: shapes, ...settings}));
                series.mapPolygons.template.setAll({stroke: white, strokeWidth: 1});
                series.mapPolygons.template.events.on('click', (e) => {
                    section.querySelector(`[data-country="${e.target.dataItem.get('id').split('-')[0]}"]`)?.click();
                });
                series.events.on('datavalidated', () => paint(series));
                allSeries.push(series);
                return series;
            }
            const ocean = chart.series.push(am5map.MapPolygonSeries.new(root, {}));
            ocean.mapPolygons.template.setAll({fill: am5.color('#add8e6'), strokeOpacity: 0, interactive: false});
            ocean.data.push({geometry: am5map.getGeoRectangle(90, 180, -90, -180)});
            const worldSeries = addSeries(world, {exclude: ['AQ']});

            // Regions replace the plain shape of their country; if a file is missing the country just stays red
            // Zoomed out, region borders would swallow the small regions, so they take the region's own colour
            const regionSeries = {};
            function adjustDetail() {
                const close = chart.get('zoomLevel', 1) > 2;
                worldSeries.mapPolygons.template.set('strokeWidth', close ? 1.5 : 1);
                Object.values(regionSeries).forEach(({border, regions}) => {
                    border.mapPolygons.template.set('strokeWidth', close ? 4 : 2);
                    regions.mapPolygons.each((polygon) => polygon.setAll({stroke: close ? white : polygon.get('fill'), strokeWidth: .5}));
                });
            }
            let wasClose = false;
            chart.on('zoomLevel', (level) => {
                if (level > 2 !== wasClose) { wasClose = level > 2; adjustDetail(); }
            });
            const regionNames = {};
            await Promise.all(Object.keys(visited).filter((code) => visited[code].length).map(async (code) => {
                try {
                    const shapes = await loadShapes(countries[code].maps[0]);
                    regionNames[code] = shapes.features.filter((shape) => visited[code].includes(shape.id)).map((shape) => shape.properties.name);
                    // The country border: a wide white line under the regions, so only its outer half shows
                    const border = chart.series.push(am5map.MapPolygonSeries.new(root, {geoJSON: shapes}));
                    border.mapPolygons.template.setAll({fill: white, stroke: white, interactive: false});
                    const regions = addSeries(shapes);
                    regionSeries[code] = {border, regions};
                    regions.events.on('datavalidated', () => {
                        worldSeries.getDataItemById(code)?.get('mapPolygon').set('forceHidden', true); // rougher than its regions
                        adjustDetail();
                    });
                } catch (error) {
                    console.warn('No regions for', code, error);
                }
            }));

            // Countries too small to see on the world map get a dot
            const dots = chart.series.push(am5map.MapPointSeries.new(root, {}));
            dots.bullets.push((root, series, dataItem) => am5.Bullet.new(root, {
                sprite: am5.Circle.new(root, {radius: 3, fill: visitedColour(dataItem.dataContext.code), stroke: white, tooltipText: '{name}'}),
            }));
            world.features.filter((shape) => shape.id in visited && am5map.getGeoArea(shape.geometry) < 1e-4).forEach((shape) => {
                dots.data.push({geometry: {type: 'Point', coordinates: Object.values(am5map.getGeoCentroid(shape.geometry))}, name: names[shape.id], code: shape.id});
            });

            chart.on('zoomLevel', (level) => dots.bulletsContainer.set('forceHidden', level > 8)); // by then the real shape is visible

            // Flights: an arc per route, rising with its length so short hops stay low
            const airportDots = am5map.MapPointSeries.new(root, {latitudeField: 'latitude', longitudeField: 'longitude'});
            const arcs = chart.series.push(am5map.MapLineSeries.new(root, {pointSeries: airportDots}));
            chart.series.push(airportDots); // after the arcs, to sit on top of them
            arcs.mapLines.template.setAll({stroke: css('--route'), strokeWidth: 1.5, strokeOpacity: .8, templateField: 'settings'});
            airportDots.bullets.push(() => am5.Bullet.new(root, {
                sprite: am5.Circle.new(root, {radius: 3, fill: css('--route'), stroke: white, tooltipText: '{title}'}),
            }));
            airportDots.data.setAll(airports);
            const radians = Math.PI / 180;
            const airport = Object.fromEntries(airports.map((item) => [item.id, item]));
            arcs.data.setAll(routes.map((pointIds) => {
                const [a, b] = pointIds.map((id) => airport[id]);
                const angle = Math.acos(Math.min(1, Math.sin(a.latitude * radians) * Math.sin(b.latitude * radians)
                    + Math.cos(a.latitude * radians) * Math.cos(b.latitude * radians) * Math.cos((a.longitude - b.longitude) * radians)));
                return {pointIds, settings: {altitude: Math.min(1e6, angle * 6371000 * .15)}}; // meters
            }));

            function show(code) {
                regionList.textContent = [...new Set(regionNames[code] ?? [])].sort().join(', ');
                const shape = world.features.find((feature) => feature.id === code)?.geometry;
                if (!shape) return chart.goHome();
                let bounds = am5map.getGeoBounds(shape);
                if (bounds.left > bounds.right || bounds.right - bounds.left > 90) { // too spread out to zoom in on (US): use the mainland
                    const mainland = shape.coordinates.map((coordinates) => ({type: 'Polygon', coordinates}))
                        .reduce((a, b) => am5map.getGeoArea(a) > am5map.getGeoArea(b) ? a : b);
                    bounds = am5map.getGeoBounds(mainland);
                }
                // turn the country to the front, then zoom in on it
                const east = bounds.right + (bounds.right < bounds.left ? 360 : 0);
                chart.zoomToGeoBounds(bounds, undefined, -(bounds.left + east) / 2, -(bounds.top + bounds.bottom) / 2);
            }
            section.querySelector('.filters').addEventListener('click', (e) => {
                const button = e.target.closest('button');
                if (button) show(button.dataset.country);
            });
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                allSeries.forEach(paint);
                adjustDetail();
                arcs.mapLines.each((line) => line.set('stroke', css('--route')));
                airportDots.bulletsContainer.children.each((dot) => dot.set('fill', css('--route')));
                dots.bulletsContainer.children.each((dot) => dot.set('fill', visitedColour(dot.dataItem.dataContext.code)));
            });
            const chosen = section.querySelector('[aria-pressed="true"]').dataset.country; // picked while loading
            if (chosen) show(chosen);
        }

        // About 500 KB compressed, so wait until the visitor is close to it
        new IntersectionObserver((entries, observer) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            observer.disconnect();
            draw().catch((error) => {
                console.error('Travel map failed to load', error);
                section.hidden = true;
            });
        }, {rootMargin: '600px'}).observe(section);
    })();
</script>

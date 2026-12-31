<?php
// The map of visited and wishlist places on the personal life page; the wishlist is in Config/Places.php
$map_countries = array_unique(array_merge(array_keys($visited_regions), $wish_countries));
?>
<?php include "_globe.php"; ?>
<script>
    (() => {
        const visited = <?= json_encode((object) $visited_regions) ?>; // {JP: ['JP-13', ...], SG: []}
        const names = <?= json_encode((object) array_combine($map_countries, array_map(fn($code) => lang('PersonalLife.country.' . $code), $map_countries)), JSON_UNESCAPED_UNICODE) ?>;
        const visitedCities = <?= json_encode($visited_cities, JSON_UNESCAPED_UNICODE) ?>; // [{title, latitude, longitude}, ...]
        const wishCountries = <?= json_encode($wish_countries) ?>; // ['CA', ...]
        const wishCities = <?= json_encode($wish_cities, JSON_UNESCAPED_UNICODE) ?>; // [{title, latitude, longitude}, ...]
        const airports = <?= json_encode($mapListAirports, JSON_UNESCAPED_UNICODE) ?>; // [{id, title, latitude, longitude}, ...]
        const routes = <?= json_encode($airRoutes) ?>; // [[airport id, airport id], ...]
        const stations = <?= json_encode($mapListStations, JSON_UNESCAPED_UNICODE) ?>; // high-speed rail, same shape as airports
        const rails = <?= json_encode($hsrRoutes) ?>; // [[[longitude, latitude], ...], ...]: the points along the track, per trip
        const cityStates = ['SG', 'HK', 'MO', 'MC', 'VA']; // one visit covers the whole place, so they get the region color
        const section = document.getElementById('travel-map');
        const regionList = section.querySelector('.map-regions');

        async function draw() {
            const [{root, chart, world}, {default: countries}] = await Promise.all([
                Globe.create('map', 'worldLow'),
                import(`${Globe.geodata}data/countries2.js`), // which region file belongs to which country
            ]);

            const css = (name) => am5.color(getComputedStyle(section).getPropertyValue(name).trim());
            const white = am5.color('#ffffff');
            const allSeries = [];
            const visitedColour = (id) => css(cityStates.includes(id) || visited[id.split('-')[0]].includes(id) ? '--visited-region' : '--visited');
            function paint(series) {
                series.mapPolygons.each((polygon) => {
                    const id = polygon.dataItem.get('id');
                    const country = id.split('-')[0];
                    const isVisited = country in visited;
                    const isWished = !isVisited && wishCountries.includes(country);
                    polygon.setAll({
                        fill: isVisited ? visitedColour(id) : css(isWished ? '--wish' : '--line'),
                        interactive: isVisited || isWished,
                        cursorOverStyle: isVisited ? 'pointer' : 'default',
                        tooltipText: !isVisited && !isWished ? '' : id === country ? names[id] : `{name}, ${names[country]}`,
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
            const worldSeries = addSeries(world, {exclude: ['AQ']});

            // Regions replace the plain shape of their country; if a file is missing the country just stays light green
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
                    const shapes = await Globe.loadShapes(countries[code].maps[0]);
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

            // Lines with a dot on each port
            function addRoutes(ports, routeLines, colour) {
                const portDots = am5map.MapPointSeries.new(root, {latitudeField: 'latitude', longitudeField: 'longitude'});
                const lines = chart.series.push(am5map.MapLineSeries.new(root, {pointSeries: portDots}));
                chart.series.push(portDots); // after the lines, to sit on top of them
                lines.mapLines.template.setAll({stroke: css(colour), strokeWidth: 1.5, strokeOpacity: .8, templateField: 'settings'});
                portDots.bullets.push(() => am5.Bullet.new(root, {
                    sprite: am5.Circle.new(root, {radius: 3, fill: css(colour), stroke: white, tooltipText: '{title}'}),
                }));
                portDots.data.setAll(ports);
                lines.data.setAll(routeLines);
                return () => { // repaint for the other theme
                    lines.mapLines.each((line) => line.set('stroke', css(colour)));
                    portDots.bulletsContainer.children.each((dot) => dot.set('fill', css(colour)));
                };
            }

            // Flights: an arc per route, rising with its length so short hops stay low
            const radians = Math.PI / 180;
            const airport = Object.fromEntries(airports.map((item) => [item.id, item]));
            const paintFlights = addRoutes(airports, routes.map((pointIds) => {
                const [a, b] = pointIds.map((id) => airport[id]);
                const angle = Math.acos(Math.min(1, Math.sin(a.latitude * radians) * Math.sin(b.latitude * radians)
                    + Math.cos(a.latitude * radians) * Math.cos(b.latitude * radians) * Math.cos((a.longitude - b.longitude) * radians)));
                return {pointIds, settings: {altitude: Math.min(1e6, angle * 6371000 * .15)}}; // meters
            }), '--route');

            // Trains: along the track, on the ground; solid, so that trips on the same track look like one line
            const paintRails = addRoutes(stations, rails.map((coordinates) => (
                {geometry: {type: 'LineString', coordinates}, settings: {strokeOpacity: 1, strokeWidth: 2}}
            )), '--rail');

            // Cities, on top so that an airport doesn't hide them
            function addCities(cities, colour) {
                const series = chart.series.push(am5map.MapPointSeries.new(root, {latitudeField: 'latitude', longitudeField: 'longitude'}));
                series.bullets.push(() => am5.Bullet.new(root, {
                    sprite: am5.Circle.new(root, {radius: 4, fill: css(colour), stroke: white, tooltipText: '{title}'}),
                }));
                series.data.setAll(cities);
                return series;
            }
            const visitedDots = addCities(visitedCities, '--visited-city');
            const wishDots = addCities(wishCities, '--wish-city');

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
                paintFlights();
                paintRails();
                visitedDots.bulletsContainer.children.each((dot) => dot.set('fill', css('--visited-city')));
                wishDots.bulletsContainer.children.each((dot) => dot.set('fill', css('--wish-city')));
                dots.bulletsContainer.children.each((dot) => dot.set('fill', visitedColour(dot.dataItem.dataContext.code)));
            });
            const chosen = section.querySelector('[aria-pressed="true"]').dataset.country; // picked while loading
            if (chosen) show(chosen);
        }

        Globe.whenNear(section, draw);
    })();
</script>

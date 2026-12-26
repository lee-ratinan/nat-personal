<?php // Loads amCharts and sets up a globe, for _travel_map.php and _bucket_map.php. amCharts is free as long as its logo stays on the map. ?>
<script>
    const Globe = (() => {
        const library = 'https://cdn.amcharts.com/lib/version/5.25.4/';
        const geodata = 'https://cdn.jsdelivr.net/npm/@amcharts/amcharts5-geodata@5.2.0/';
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

        /** Draws the empty globe in the element with this id; file is the world map to load with it, returned as world */
        async function create(id, file) {
            const [world] = await Promise.all([
                loadShapes(file),
                loadScript('index.js', 'sha384-wXLmDYwSrFkP2/qLJaAH38g/cMQESeLTlgZsLoBUB7o+ugsuxwjbbG8K5U1XzzNl')
                    .then(() => loadScript('map.js', 'sha384-4/cR8pg5+hBWHslRWa08Ks80cODOX6RcXJqu+8bYbzllBRBpswEUDRouaFMjeawx')),
            ]);
            const root = am5.Root.new(id, {tapToActivate: true}); // a swipe over the map still scrolls the page
            const grey = am5.color('#6b7380'); // zoom buttons, readable in both themes
            ['', 'Hover', 'Down', 'Active'].forEach((state) => root.interfaceColors.set('primaryButton' + state, grey));
            const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const chart = root.container.children.push(am5map.MapChart.new(root, {
                projection: am5map.geoOrthographic(), // drag to turn it
                rotationX: -115, rotationY: -15, homeRotationX: -115, homeRotationY: -15, // opens on East and Southeast Asia
                panX: 'rotateX', panY: 'rotateY', wheelX: 'none', wheelY: 'none',
                maxZoomLevel: 64, animationDuration: still ? 0 : 1000,
            }));
            chart.set('zoomControl', am5map.ZoomControl.new(root, {}));
            const ocean = chart.series.push(am5map.MapPolygonSeries.new(root, {}));
            ocean.mapPolygons.template.setAll({fill: am5.color('#add8e6'), strokeOpacity: 0, interactive: false});
            ocean.data.push({geometry: am5map.getGeoRectangle(90, 180, -90, -180)});
            return {root, chart, world};
        }

        /** Runs draw once the visitor is close to the element: a globe is about 500 KB compressed */
        function whenNear(element, draw) {
            new IntersectionObserver((entries, observer) => {
                if (!entries.some((entry) => entry.isIntersecting)) return;
                observer.disconnect();
                draw().catch((error) => {
                    console.error('Map failed to load', error);
                    element.hidden = true;
                });
            }, {rootMargin: '600px'}).observe(element);
        }

        return {geodata, loadShapes, create, whenNear};
    })();
</script>

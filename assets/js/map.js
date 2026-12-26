/*
 * الخرائط (مكتبة Leaflet الموجودة في assets/vendor).
 * خاصية data-map في الصفحة تحدد نوع الخريطة:
 *   point  مكان حملة واحدة
 *   pick   اختيار مكان التجمّع عند إنشاء حملة
 *   all    كل الحملات القادمة
 */
(function () {
    'use strict';

    const box = document.querySelector('[data-map]');
    const icons = document.querySelector('.icon use').getAttribute('href').split('#')[0];
    const tree = L.divIcon({
        className: '',
        html: `<span class="marker"><svg class="icon" aria-hidden="true"><use href="${icons}#tree"></use></svg></span>`,
        iconSize: [36, 36],
        iconAnchor: [18, 42],
        popupAnchor: [0, -40],
    });

    const map = L.map(box, {
        zoomControl: false,
        minZoom: 5,
        maxBounds: [[25, 34], [41.5, 53]],
        scrollWheelZoom: box.dataset.map === 'all',
    }).fitBounds([[29.1, 38.9], [37.3, 48.5]]);
    L.control.zoom({ zoomInTitle: 'تكبير', zoomOutTitle: 'تصغير' }).addTo(map);
    map.attributionControl.setPrefix(false);

    // خريطة المحافظات من ملف محلي، تحت خريطة الشوارع: تظهر وحدها إذا لم يتوفر إنترنت
    map.createPane('governorates').style.zIndex = 100;
    fetch('assets/data/iraq.json').then((response) => response.json()).then((data) => {
        L.geoJSON(data, {
            pane: 'governorates',
            interactive: false,
            style: { className: 'governorate' },
            onEachFeature: (governorate, shape) => {
                const name = L.divIcon({ className: 'governorate-name', html: governorate.properties.name, iconSize: [90, 20] });
                L.marker(shape.getBounds().getCenter(), { icon: name, pane: 'governorates', interactive: false, keyboard: false }).addTo(map);
            },
        }).addTo(map);
    });

    // خريطة الشوارع من الإنترنت. إذا لم تصل فلا فائدة من التقريب الشديد
    let closeZoom = 12;
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
    }).addTo(map).once('tileerror', () => {
        closeZoom = 7;
        if (map.getZoom() > closeZoom) {
            map.setZoom(closeZoom);
        }
    });

    ({ point: showPoint, pick: pickPoint, all: showAll })[box.dataset.map]();

    function showPoint() {
        const place = [box.dataset.lat, box.dataset.lng];
        map.setView(place, closeZoom);
        L.marker(place, { icon: tree, interactive: false, keyboard: false }).addTo(map);
    }

    function pickPoint() {
        const cities = JSON.parse(box.dataset.cities);
        const city = document.getElementById('city');
        const lat = document.getElementById('lat');
        const lng = document.getElementById('lng');
        const marker = L.marker([0, 0], { icon: tree, draggable: true });

        function choose(place) {
            lat.value = place.lat.toFixed(6);
            lng.value = place.lng.toFixed(6);
            marker.setLatLng(place).addTo(map);
        }
        function goToCity() {
            if (cities[city.value]) {
                map.setView(cities[city.value], closeZoom);
            }
        }

        map.on('click', (event) => choose(event.latlng));
        marker.on('dragend', () => choose(marker.getLatLng()));
        city.addEventListener('change', () => {
            lat.value = lng.value = ''; // المكان السابق كان في مدينة أخرى
            marker.remove();
            goToCity();
        });

        goToCity();
        if (lat.value && lng.value) {
            choose(L.latLng(lat.value, lng.value));
            map.panTo(marker.getLatLng());
        }
    }

    function showAll() {
        const markers = {};
        const used = {};

        JSON.parse(box.dataset.points).forEach((campaign) => {
            // الحملات التي لم يحدد أصحابها المكان تقع كلها في مركز المدينة، فنباعد بينها قليلاً
            const key = campaign.lat + ',' + campaign.lng;
            const before = used[key] || 0;
            used[key] = before + 1;

            markers[campaign.id] = L.marker([campaign.lat, campaign.lng + before * 0.06], { icon: tree, title: campaign.title, alt: campaign.title })
                .bindPopup(() => describe(campaign))
                .on('popupopen', () => highlight(campaign.id, true))
                .on('popupclose', () => highlight(campaign.id, false))
                .addTo(map);
        });
        if (Object.keys(markers).length) {
            map.fitBounds(L.featureGroup(Object.values(markers)).getBounds().pad(0.15), { maxZoom: 9 });
        }

        document.querySelectorAll('[data-point]').forEach((link) => link.addEventListener('click', (event) => {
            event.preventDefault();
            box.scrollIntoView({ block: 'nearest' });
            markers[link.dataset.point].openPopup();
        }));
    }

    function highlight(id, on) {
        document.querySelector(`[data-point="${id}"]`).classList.toggle('is-active', on);
    }

    // محتوى النافذة الصغيرة. العنوان كتبه مستخدم، لذلك نضيفه كنص وليس HTML
    function describe(campaign) {
        const content = document.createElement('div');
        const title = document.createElement('b');
        title.textContent = campaign.title;
        content.append(title, campaign.place, document.createElement('br'),
            campaign.date, document.createElement('br'), campaign.count, document.createElement('br'));

        const link = document.createElement('a');
        link.href = 'campaign.php?id=' + campaign.id;
        link.textContent = 'عرض الحملة والتسجيل';
        content.append(link);
        return content;
    }
})();

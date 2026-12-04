import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const mapElement = document.querySelector('#malaria-map');

if (mapElement) {
    const mapStatus = document.querySelector('#map-status');
    const reportYear = document.querySelector('#report-year');
    const regionSearch = document.querySelector('#region-search');
    const regionList = document.querySelector('#region-list');
    const regionResults = document.querySelector('#region-results');
    const selectedRegionTitle = document.querySelector('#selected-region-title');
    const mapYear = document.querySelector('#map-year');
    const annualChart = document.querySelector('#annual-chart');
    const map = L.map(mapElement, {
        zoomControl: false,
        scrollWheelZoom: false,
    }).setView([-8.55, 117.55], 7);

    const openStreetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
    }).addTo(map);

    const satellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 18,
            attribution: 'Tiles &copy; Esri',
        },
    );

    L.control.zoom({ position: 'bottomright' }).addTo(map);

    const regionLayers = new Map();
    const regionButtons = new Map();
    let boundaryLayer = null;
    let selectedRegionCode = '52.04';
    let dataByYear = new Map();
    let selectedYear = null;

    const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(value);
    const formatPercentage = (value) =>
        value === null ? '—' : `${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(value)}%`;

    const percentageColor = (value) => {
        if (value === null) {
            return '#d9e0e2';
        }

        if (value < 70) {
            return '#c77a67';
        }

        if (value < 90) {
            return '#dfb77b';
        }

        if (value < 98) {
            return '#91b5a7';
        }

        return '#4c9181';
    };

    const selectedRegion = () => dataByYear.get(selectedYear).regions.find((region) => region.code === selectedRegionCode);

    const createPopup = (code) => {
        const region = dataByYear.get(selectedYear).regions.find((entry) => entry.code === code);
        const popup = document.createElement('div');
        const title = document.createElement('strong');
        const cases = document.createElement('p');
        const treatment = document.createElement('p');

        title.textContent = region.name;
        cases.textContent = `Kasus positif: ${formatNumber(region.positive_cases)} orang`;
        treatment.textContent = `Pengobatan standar: ${formatPercentage(region.standard_treatment_percentage)}`;
        popup.append(title, cases, treatment);

        return popup;
    };

    const updateRegionList = () => {
        const regions = dataByYear.get(selectedYear).regions;

        for (const region of regions) {
            const button = regionButtons.get(region.code);

            if (!button) {
                continue;
            }

            button.querySelector('.region-brief').textContent =
                `${formatNumber(region.positive_cases)} kasus · ${formatPercentage(region.standard_treatment_percentage)}`;
            button.setAttribute('aria-pressed', region.code === selectedRegionCode ? 'true' : 'false');
        }

        const query = regionSearch.value.trim().toLocaleLowerCase('id');
        let visibleCount = 0;

        for (const item of regionList.children) {
            const button = item.querySelector('button');
            const matches = button.querySelector('.district-item-name').textContent.toLocaleLowerCase('id').includes(query);

            item.hidden = !matches;

            if (matches) {
                visibleCount += 1;
            }
        }

        regionResults.textContent = query
            ? `${visibleCount} kabupaten/kota ditemukan`
            : `${visibleCount} kabupaten/kota · data ${selectedYear}`;
    };

    const selectRegion = (code, openPopup = true) => {
        const layer = regionLayers.get(code);

        if (!layer) {
            return;
        }

        selectedRegionCode = code;
        const region = selectedRegion();

        selectedRegionTitle.textContent = region.name;
        document.querySelector('#selected-positive').textContent = `${formatNumber(region.positive_cases)} orang`;
        document.querySelector('#selected-treated').textContent = `${formatNumber(region.treated_cases)} orang`;
        document.querySelector('#selected-rate').textContent = formatPercentage(region.standard_treatment_percentage);

        if (boundaryLayer) {
            boundaryLayer.eachLayer((districtLayer) => {
                boundaryLayer.resetStyle(districtLayer);
            });
        }

        layer.setStyle({
            color: '#183d5a',
            weight: 2.5,
            fillOpacity: 0.88,
        });

        updateRegionList();

        if (openPopup) {
            const bounds = layer.getBounds();

            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [24, 24], maxZoom: 9 });
            }

            layer.openPopup();
        }
    };

    const renderAnnualChart = (years) => {
        const ascendingYears = [...years].sort((first, second) => first.year - second.year);
        const maximumCases = Math.max(...ascendingYears.map((entry) => entry.province.positive_cases));

        annualChart.replaceChildren();

        for (const entry of ascendingYears) {
            const bar = document.createElement('button');
            const value = document.createElement('span');
            const fill = document.createElement('span');
            const year = document.createElement('span');
            const height = Math.max((entry.province.positive_cases / maximumCases) * 100, 3);

            bar.type = 'button';
            bar.className = 'annual-bar';
            bar.setAttribute(
                'aria-label',
                `${entry.year}: ${formatNumber(entry.province.positive_cases)} kasus positif. Pilih tahun ini.`,
            );
            bar.title = `${entry.year}: ${formatNumber(entry.province.positive_cases)} kasus`;
            bar.addEventListener('click', () => {
                reportYear.value = String(entry.year);
                reportYear.dispatchEvent(new Event('change'));
            });

            value.className = 'annual-bar-value';
            value.textContent = formatNumber(entry.province.positive_cases);
            fill.className = 'annual-bar-fill';
            fill.style.height = `${height}%`;
            year.className = 'annual-bar-year';
            year.textContent = String(entry.year);
            bar.append(value, fill, year);
            annualChart.append(bar);
        }
    };

    const renderYear = (year) => {
        const entry = dataByYear.get(year);

        selectedYear = year;
        document.querySelector('#stat-positive').textContent = formatNumber(entry.province.positive_cases);
        document.querySelector('#stat-treated').textContent = formatNumber(entry.province.treated_cases);
        document.querySelector('#stat-standard-rate').textContent = formatPercentage(entry.province.standard_treatment_percentage)
            .replace('%', '');
        mapYear.textContent = String(year);

        for (const [code, layer] of regionLayers) {
            const region = entry.regions.find((item) => item.code === code);

            layer.setStyle({
                color: '#fff',
                weight: 1.4,
                opacity: 1,
                fillColor: percentageColor(region.standard_treatment_percentage),
                fillOpacity: 0.72,
            });
            layer.setPopupContent(createPopup(code));
        }

        updateRegionList();
        selectRegion(selectedRegionCode, false);
    };

    const validateData = (dataset, geoJson) => {
        if (
            !Array.isArray(dataset.years) ||
            dataset.years.length !== 8 ||
            geoJson.type !== 'FeatureCollection' ||
            !Array.isArray(geoJson.features)
        ) {
            throw new Error('Data malaria harus berisi delapan tahun dan batas wilayah dalam FeatureCollection.');
        }

        const expectedCodes = new Set(['52.01', '52.02', '52.03', '52.04', '52.05', '52.06', '52.07', '52.08', '52.71', '52.72']);
        const boundaryCodes = new Set();

        for (const feature of geoJson.features) {
            const properties = feature.properties;

            if (
                !properties?.kode_kabupaten_kota ||
                !properties?.kabupaten_kota ||
                properties.provinsi !== 'Nusa Tenggara Barat' ||
                !feature.geometry ||
                boundaryCodes.has(properties.kode_kabupaten_kota)
            ) {
                throw new Error('Batas peta berisi kode wilayah ganda atau data wilayah NTB tidak valid.');
            }

            boundaryCodes.add(properties.kode_kabupaten_kota);
        }

        if (boundaryCodes.size !== expectedCodes.size || [...expectedCodes].some((code) => !boundaryCodes.has(code))) {
            throw new Error('Peta tidak berisi sepuluh batas kabupaten/kota NTB yang sesuai dengan kode Kemendagri.');
        }

        const years = new Set();

        for (const entry of dataset.years) {
            if (
                !Number.isInteger(entry.year) ||
                years.has(entry.year) ||
                !Array.isArray(entry.regions) ||
                entry.regions.length !== expectedCodes.size ||
                !entry.province
            ) {
                throw new Error('Data malaria memiliki tahun ganda atau tidak berisi sepuluh kabupaten/kota.');
            }

            years.add(entry.year);
            const regionCodes = new Set();

            for (const region of entry.regions) {
                if (
                    !expectedCodes.has(region.code) ||
                    regionCodes.has(region.code) ||
                    typeof region.name !== 'string' ||
                    !Number.isFinite(region.positive_cases) ||
                    !Number.isFinite(region.treated_cases) ||
                    !(region.standard_treatment_percentage === null || Number.isFinite(region.standard_treatment_percentage))
                ) {
                    throw new Error(`Data malaria ${entry.year} memiliki baris kabupaten/kota yang tidak valid.`);
                }

                regionCodes.add(region.code);
            }

            if (
                [...expectedCodes].some((code) => !regionCodes.has(code)) ||
                entry.regions.reduce((total, region) => total + region.positive_cases, 0) !== entry.province.positive_cases ||
                entry.regions.reduce((total, region) => total + region.treated_cases, 0) !== entry.province.treated_cases
            ) {
                throw new Error(`Jumlah kasus kabupaten/kota ${entry.year} tidak sesuai dengan total Provinsi NTB.`);
            }
        }
    };

    const loadData = async () => {
        try {
            const [datasetResponse, boundaryResponse] = await Promise.all([
                fetch('/data/malaria-ntb.json'),
                fetch('/data/ntb-kabupaten-kota.geojson'),
            ]);

            if (!datasetResponse.ok || !boundaryResponse.ok) {
                throw new Error(
                    `Permintaan data WebGIS gagal: data ${datasetResponse.status}, batas ${boundaryResponse.status}.`,
                );
            }

            const [dataset, geoJson] = await Promise.all([datasetResponse.json(), boundaryResponse.json()]);

            validateData(dataset, geoJson);
            dataByYear = new Map(dataset.years.map((entry) => [entry.year, entry]));

            const sortedYears = [...dataByYear.keys()].sort((first, second) => second - first);
            reportYear.replaceChildren();

            for (const year of sortedYears) {
                const option = document.createElement('option');

                option.value = String(year);
                option.textContent = String(year);
                reportYear.append(option);
            }

            reportYear.value = String(sortedYears[0]);
            selectedYear = sortedYears[0];
            reportYear.addEventListener('change', () => renderYear(Number(reportYear.value)));

            const sortedFeatures = [...geoJson.features].sort((first, second) =>
                first.properties.kabupaten_kota.localeCompare(second.properties.kabupaten_kota, 'id'),
            );

            for (const feature of sortedFeatures) {
                const code = feature.properties.kode_kabupaten_kota;
                const item = document.createElement('li');
                const button = document.createElement('button');
                const name = document.createElement('span');
                const brief = document.createElement('span');

                button.type = 'button';
                button.className = 'district-item';
                button.setAttribute('aria-pressed', 'false');
                name.className = 'district-item-name';
                name.textContent = feature.properties.kabupaten_kota;
                brief.className = 'region-brief';
                button.append(name, brief);
                button.addEventListener('click', () => selectRegion(code));
                item.append(button);
                regionList.append(item);
                regionButtons.set(code, button);
            }

            boundaryLayer = L.geoJSON(geoJson, {
                style: (feature) => {
                    const region = dataByYear.get(selectedYear)?.regions.find(
                        (entry) => entry.code === feature.properties.kode_kabupaten_kota,
                    );

                    return {
                        color: '#fff',
                        weight: 1.4,
                        opacity: 1,
                        fillColor: percentageColor(region?.standard_treatment_percentage ?? null),
                        fillOpacity: 0.72,
                    };
                },
                onEachFeature: (feature, layer) => {
                    const code = feature.properties.kode_kabupaten_kota;

                    layer.bindPopup(createPopup(code));
                    layer.bindTooltip(feature.properties.kabupaten_kota, { sticky: true });
                    regionLayers.set(code, layer);
                    layer.on('mouseover', () => {
                        if (code !== selectedRegionCode) {
                            layer.setStyle({ weight: 2.2, fillOpacity: 0.9 });
                        }
                    });
                    layer.on('mouseout', () => {
                        if (code !== selectedRegionCode) {
                            boundaryLayer.resetStyle(layer);
                        }
                    });
                    layer.on('click', () => selectRegion(code));
                },
            }).addTo(map);

            const bounds = boundaryLayer.getBounds();

            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [28, 28] });
            }

            L.control
                .layers(
                    {
                        OpenStreetMap: openStreetMap,
                        'Citra satelit': satellite,
                    },
                    { 'Batas kabupaten/kota': boundaryLayer },
                    { position: 'topright', collapsed: true },
                )
                .addTo(map);

            renderAnnualChart(dataset.years);
            renderYear(sortedYears[0]);
            regionSearch.addEventListener('input', updateRegionList);
            mapStatus.textContent = 'Data 2018–2025 dan 10 batas kabupaten/kota NTB berhasil dimuat.';
        } catch (error) {
            console.error('Gagal memuat data WebGIS malaria NTB.', error);
            mapStatus.textContent = 'Data atau batas kabupaten/kota gagal dimuat. Muat ulang halaman untuk mencoba kembali.';
            mapStatus.classList.add('map-status-error');
            regionResults.textContent = 'Data kabupaten/kota gagal dimuat.';
            selectedRegionTitle.textContent = 'Data tidak tersedia';
        }
    };

    loadData();
    window.addEventListener('resize', () => map.invalidateSize());
}

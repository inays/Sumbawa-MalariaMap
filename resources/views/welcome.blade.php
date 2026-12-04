<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f8">
    <meta name="description" content="WebGIS malaria Nusa Tenggara Barat per kabupaten/kota, berdasarkan data 2018–2025.">
    <title>WebGIS Malaria Nusa Tenggara Barat</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <a class="brand" href="#overview" aria-label="SIG Sumbawa, kembali ke ringkasan">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M16 3.5 27 9.75v12.5L16 28.5 5 22.25V9.75L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m5.5 10 10.5 6 10.5-6M16 16v12M10.5 6.7 21.5 13v6.2L16 22.4l-5.5-3.2v-6.1" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        <circle cx="16" cy="16" r="2" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>SIG NTB</strong>
                    <span>HEALTH INTELLIGENCE</span>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="nav-link is-active" href="#overview">Ringkasan</a>
                <a class="nav-link" href="#map">Peta wilayah</a>
                <a class="nav-link" href="#insights">Analisis data</a>
            </nav>

            <div class="topbar-meta">
                <span class="live-dot" aria-hidden="true"></span>
                <span>Data malaria NTB · 2018–2025</span>
            </div>
        </header>

        <main id="overview" class="dashboard">
            <section class="page-heading" aria-labelledby="page-title">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> SISTEM INFORMASI GEOGRAFIS · MALARIA</p>
                    <h1 id="page-title">Surveilans Malaria <span>Provinsi Nusa Tenggara Barat</span></h1>
                    <p class="page-description">Kasus positif dan pengobatan standar per kabupaten/kota, berdasarkan data malaria NTB tahun 2018–2025.</p>
                </div>
                <div class="report-chip">
                    <span class="report-chip-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20" fill="none">
                            <path d="M5.5 2.75h6l3 3v11.5h-9V2.75Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                            <path d="M11.5 2.75v3.5H15M8 9h4M8 12h4M8 15h2.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <label for="report-year">
                        <strong>TAHUN DATA</strong>
                        <select id="report-year" aria-label="Pilih tahun data malaria"></select>
                    </label>
                </div>
            </section>

            <section class="metrics-grid" aria-label="Indikator malaria Provinsi Nusa Tenggara Barat">
                <article class="metric-card metric-card-primary">
                    <div class="metric-top">
                        <span class="metric-label">KASUS POSITIF NTB</span>
                        <span class="metric-icon metric-icon-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 21s7-3.6 7-9V5l-7-2-7 2v7c0 5.4 7 9 7 9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                <path d="M9 12h6M12 9v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </div>
                    <div class="metric-value"><span id="stat-positive">—</span> <span>orang</span></div>
                    <div class="metric-caption">kasus positif malaria</div>
                    <div class="metric-accent accent-blue"></div>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <span class="metric-label">MENDAPAT PENGOBATAN</span>
                        <span class="metric-icon metric-icon-coral" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/>
                                <path d="m16 16 4.2 4.2M8 10.8l1.9 1.9 3.8-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <div class="metric-value"><span id="stat-treated">—</span> <span>orang</span></div>
                    <div class="metric-caption">kasus positif yang diobati</div>
                    <div class="metric-accent accent-coral"></div>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <span class="metric-label">PENGOBATAN STANDAR</span>
                        <span class="metric-icon metric-icon-teal" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M9 3h6M10 3v6l-5.2 8.6A2.3 2.3 0 0 0 6.8 21h10.4a2.3 2.3 0 0 0 2-3.4L14 9V3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 15h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </div>
                    <div class="metric-value"><span id="stat-standard-rate">—</span><span class="metric-unit">%</span></div>
                    <div class="metric-caption">persentase kasus diobati sesuai standar</div>
                    <div class="metric-accent accent-teal"></div>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <span class="metric-label">WILAYAH TERDATA</span>
                        <span class="metric-icon metric-icon-green" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 21s7-3.6 7-9V5l-7-2-7 2v7c0 5.4 7 9 7 9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <div class="metric-value">10 <span>kab/kota</span></div>
                    <div class="metric-caption">kabupaten dan kota di Provinsi NTB</div>
                    <div class="metric-accent accent-green"></div>
                </article>
            </section>

            <div class="content-grid">
                <section id="map" class="map-card panel" aria-labelledby="map-title">
                    <div class="panel-heading map-heading">
                        <div>
                            <p class="section-kicker">01 / PETA INTERAKTIF</p>
                            <h2 id="map-title">Malaria per kabupaten/kota</h2>
                            <p class="panel-subtitle">Nusa Tenggara Barat · pilih wilayah untuk melihat data</p>
                        </div>
                        <span class="map-year"><span class="map-year-dot"></span> DATA <span id="map-year">2025</span></span>
                    </div>
                    <div class="map-frame">
                        <div id="malaria-map" aria-label="Peta interaktif data malaria pada 10 kabupaten dan kota di Nusa Tenggara Barat"></div>
                        <div class="map-tag">
                            <span class="map-tag-dot"></span>
                            <span>10 kabupaten/kota</span>
                        </div>
                        <div id="map-status" class="map-status" role="status" aria-live="polite">Memuat data dan batas wilayah…</div>
                    </div>
                    <div class="map-footer">
                        <div class="map-legend">
                            <span class="legend-item"><i class="legend-swatch rate-low"></i> &lt;70%</span>
                            <span class="legend-item"><i class="legend-swatch rate-mid"></i> 70–&lt;90%</span>
                            <span class="legend-item"><i class="legend-swatch rate-high"></i> 90–&lt;98%</span>
                            <span class="legend-item"><i class="legend-swatch rate-full"></i> ≥98%</span>
                            <span class="legend-item"><i class="legend-swatch rate-na"></i> Tidak tersedia</span>
                        </div>
                        <p>Warna menunjukkan persentase pengobatan standar.</p>
                    </div>
                </section>

                <aside class="insights-column" aria-label="Data kabupaten dan kota">
                    <section class="district-directory panel" aria-labelledby="region-directory-title">
                        <div class="district-directory-heading">
                            <div>
                                <p class="section-kicker">10 WILAYAH ADMINISTRASI</p>
                                <h2 id="region-directory-title">Daftar kab/kota <span id="region-total">10</span></h2>
                            </div>
                        </div>
                        <label class="district-search-label" for="region-search">Cari kabupaten/kota</label>
                        <div class="district-search">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <circle cx="8.75" cy="8.75" r="5.75" stroke="currentColor" stroke-width="1.5"/>
                                <path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input id="region-search" type="search" placeholder="Cari kabupaten/kota…" autocomplete="off">
                        </div>
                        <p id="region-results" class="district-results" aria-live="polite">Memuat kabupaten/kota…</p>
                        <ul id="region-list" class="district-list" aria-label="Pilih kabupaten atau kota di NTB"></ul>
                        <div class="selected-district">
                            <span class="location-label">WILAYAH DIPILIH</span>
                            <h3 id="selected-region-title">Memuat data…</h3>
                            <div class="selected-region-stats">
                                <div><span>Kasus positif</span><strong id="selected-positive">—</strong></div>
                                <div><span>Mendapat pengobatan</span><strong id="selected-treated">—</strong></div>
                                <div><span>Pengobatan standar</span><strong id="selected-rate">—</strong></div>
                            </div>
                        </div>
                    </section>

                    <section id="insights" class="trend-card panel" aria-labelledby="annual-chart-title">
                        <div class="trend-heading">
                            <div>
                                <p class="section-kicker">02 / TREN TAHUNAN NTB</p>
                                <h2 id="annual-chart-title">Kasus positif</h2>
                            </div>
                            <span class="trend-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 7.5h5l3 4 3-2.5 5 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.5 16H20v-3.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                        <div id="annual-chart" class="annual-chart" role="group" aria-label="Pilih tahun pada grafik jumlah kasus positif malaria di NTB"></div>
                        <p class="trend-footnote">Jumlah kasus positif Provinsi NTB menurut tahun pada file data.</p>
                    </section>
                </aside>
            </div>

            <section class="lower-grid" aria-label="Keterangan dataset">
                <article class="detail-card panel">
                    <div class="detail-heading">
                        <div>
                            <p class="section-kicker">SUMBER DATA</p>
                            <h2>Dataset malaria Provinsi NTB</h2>
                        </div>
                        <span class="gender-badge">2018–2025</span>
                    </div>
                    <p class="dataset-note">Data berisi jumlah kasus positif, jumlah yang mendapat pengobatan, dan persentase kasus yang mendapat pengobatan standar untuk 10 kabupaten/kota. Angka tingkat provinsi ditampilkan sebagai total pembanding.</p>
                </article>

                <article class="detail-card panel">
                    <div class="detail-heading">
                        <div>
                            <p class="section-kicker">CARA BACA</p>
                            <h2>Persentase dan data kosong</h2>
                        </div>
                        <span class="gender-badge">per tahun</span>
                    </div>
                    <p class="dataset-note">Nilai tanda “—” pada file sumber ditampilkan sebagai tidak tersedia, bukan 0%. Angka kabupaten/kota tidak digabung antar-tahun.</p>
                </article>
            </section>

            <footer class="page-footer">
                <p><strong>Sumber data:</strong> data persentase kasus malaria mendapat pengobatan standar di NTB, 2018–2025 (file Excel yang diberikan).</p>
                <p><strong>Sumber peta:</strong> batas kabupaten/kota BIG · Peta dasar © OpenStreetMap.</p>
            </footer>
        </main>
    </div>
</body>
</html>

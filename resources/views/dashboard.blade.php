<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Agro-Klimatologi | BMKG Sumut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bmkg-navy: #003366;
            --bmkg-blue: #0066cc;
            --bg: #f0f4f8;
            --success: #28a745;
            --compare-color: #dc3545;
            --cb-blue: #005AB5;
            --cb-red: #DC3220;
            --section-gap: 28px;
        }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background-color: var(--bg); color: #334155; font-size: 0.85rem; }

        /* ===== NAVBAR ===== */
        .navbar-bmkg { background: linear-gradient(135deg, var(--bmkg-navy) 0%, #004080 100%); color: white; padding: 12px 24px; border-bottom: 4px solid var(--bmkg-blue); }

        /* ===== FILTER CARD ===== */
        .filter-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,51,102,0.07), 0 1px 3px rgba(0,0,0,0.04);
            padding: 0; margin-bottom: var(--section-gap); border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .filter-form-area {
            padding: 18px 22px 14px;
            background: linear-gradient(180deg, #fafbfd 0%, #ffffff 100%);
        }
        .filter-label { font-size: 0.68rem; font-weight: 700; color: #475569; letter-spacing: 0.02em; margin-bottom: 5px; display: flex; align-items: center; gap: 5px; }
        .filter-label .dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
        .filter-select {
            border-radius: 10px !important; border: 1.5px solid #e2e8f0 !important;
            font-size: 0.82rem !important; font-weight: 600 !important; color: #1e293b !important;
            padding: 8px 12px !important; transition: all 0.2s;
            background-color: #fff !important;
        }
        .filter-select:focus { border-color: var(--bmkg-blue) !important; box-shadow: 0 0 0 3px rgba(0,102,204,0.1) !important; }
        .filter-select.compare-select { border-color: #fca5a5 !important; background-color: #fffbfb !important; }
        .filter-select.compare-select:focus { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239,68,68,0.1) !important; }
        .btn-proses {
            background: linear-gradient(135deg, var(--bmkg-navy) 0%, #004d99 100%) !important;
            border: none !important; border-radius: 10px !important;
            font-size: 0.8rem !important; font-weight: 700 !important;
            padding: 9px 20px !important; letter-spacing: 0.03em;
            transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,51,102,0.25);
        }
        .btn-proses:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,51,102,0.35); }

        .ringkasan-row {
            display: flex; flex-wrap: wrap; gap: 0;
            background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
            border-top: 1px solid #e9eef4;
            padding: 0;
        }
        .ringkasan-item {
            flex: 1 1 0; min-width: 140px;
            display: flex; align-items: center; gap: 10px;
            padding: 11px 18px;
            border-right: 1px solid #e9eef4;
            font-size: 0.75rem; color: #475569;
            transition: background 0.15s;
        }
        .ringkasan-item:last-child { border-right: none; }
        .ringkasan-item:hover { background: #f1f5f9; }
        .ringkasan-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .ringkasan-item .ri-label { font-weight: 500; color: #64748b; font-size: 0.68rem; }
        .ringkasan-item .ri-value { font-weight: 800; color: #1e293b; font-size: 0.85rem; display: block; line-height: 1.1; }
        .ringkasan-tahun {
            display: flex; align-items: center; gap: 8px;
            padding: 11px 18px; margin-left: auto;
            background: var(--bmkg-navy); color: white;
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.02em;
            min-width: fit-content;
        }

        /* ===== SECTION HEADERS ===== */
        .section-block { margin-bottom: var(--section-gap); }
        .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .section-number { background: var(--bmkg-navy); color: white; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800; flex-shrink: 0; }
        .section-title { font-size: 1.05rem; font-weight: 800; color: var(--bmkg-navy); margin: 0; }
        .section-subtitle { font-size: 0.7rem; color: #94a3b8; margin: 0; }

        /* ===== CARDS ===== */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); background: white; }
        .card-header-title { font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.03em; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }

        /* ===== MAP ===== */
        #map { height: 100%; min-height: 380px; border-radius: 10px; z-index: 1; }
        .map-card { flex: 1; display: flex; flex-direction: column; }
        .map-card #map { flex: 1; }
        .col-peta { display: flex; flex-direction: column; }

        /* ===== STAT CARDS ===== */
        .stat-card { padding: 12px 14px; border-radius: 10px; border-left: 4px solid var(--bmkg-blue); background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .stat-label { font-size: 0.62rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.02em; }
        .stat-value { font-size: 1.05rem; font-weight: 800; color: var(--bmkg-navy); display: block; margin-top: 2px; }

        /* ===== RINGKASAN 3 PARAMETER PANEL ===== */
        .param-summary-panel { max-height: 520px; overflow-y: auto; padding-right: 6px; }
        .param-summary-card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 12px; background: white; }
        .param-summary-card .param-icon { font-size: 1.4rem; }
        .param-summary-card .param-name { font-size: 0.85rem; font-weight: 700; color: #1e293b; }
        .param-summary-card .param-main-value { font-size: 1.3rem; font-weight: 800; }
        .param-bar-track { height: 8px; background: #f1f5f9; border-radius: 99px; overflow: hidden; margin: 4px 0; }
        .param-bar-fill { height: 100%; border-radius: 99px; transition: width 0.5s ease; }
        .param-status { font-size: 0.68rem; font-weight: 700; padding: 2px 10px; border-radius: 20px; display: inline-block; }
        .status-normal { background: #f0fdf4; color: #16a34a; }
        .status-warning { background: #fffbeb; color: #d97706; }
        .status-danger { background: #fef2f2; color: #dc2626; }

        /* ===== CHARTS ===== */
        .chart-line-container { height: 300px; position: relative; }
        .chart-small-container { height: 220px; position: relative; }

        /* ===== PARAMETER TABS ===== */
        .param-tabs { display: flex; gap: 6px; margin-bottom: 14px; flex-wrap: wrap; }
        .param-tab {
            padding: 8px 18px; border-radius: 24px; border: 2px solid #e2e8f0;
            background: white; font-size: 0.78rem; font-weight: 700;
            cursor: pointer; transition: all 0.2s; color: #64748b;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .param-tab:hover { background: #f1f5f9; transform: translateY(-1px); }
        .param-tab.active[data-param="curah_hujan"] { background: #0066cc; color: white; border-color: #0066cc; box-shadow: 0 3px 12px rgba(0,102,204,0.3); }
        .param-tab.active[data-param="suhu"] { background: #ef4444; color: white; border-color: #ef4444; box-shadow: 0 3px 12px rgba(239,68,68,0.3); }
        .param-tab.active[data-param="kelembapan"] { background: #10b981; color: white; border-color: #10b981; box-shadow: 0 3px 12px rgba(16,185,129,0.3); }

        /* ===== CROP GRID ===== */
        .crop-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; max-height: 400px; overflow-y: auto; padding-right: 5px; }
        .crop-card { background: #fff; padding: 12px 10px; border-radius: 10px; text-align: center; border: 1px solid #e2e8f0; border-bottom: 4px solid #cbd5e1; transition: 0.2s; position: relative; }
        .crop-card.suitable { background: #f0fff4; border-color: #bbf7d0; border-bottom-color: var(--success); }
        .crop-icon { font-size: 1.8rem; display: block; margin-bottom: 4px; }
        .crop-name { font-size: 0.8rem; font-weight: 800; color: #1e293b; display: block; line-height: 1.2; margin-bottom: 8px; }

        /* ===== TABLE ===== */
        .table-scroll-wrapper { max-height: 500px; overflow-y: auto; }
        .table-custom { font-size: 0.75rem; }

        /* ===== WARNING CARDS ===== */
        .warning-card { border-radius: 10px; padding: 14px; border-left: 5px solid; margin-bottom: 10px; background: white; }
        .warning-danger { border-left-color: #ef4444; background: #fef2f2; }
        .warning-warning { border-left-color: #f59e0b; background: #fffbeb; }
        .warning-success { border-left-color: #10b981; background: #f0fdf4; }
        .warning-info { border-left-color: #3b82f6; background: #eff6ff; }

        /* ===== FOOTER ===== */
        .footer-bmkg { background: white; padding: 30px 0; margin-top: 40px; border-top: 3px solid var(--bmkg-navy); }

        /* ===== MAP MARKERS ===== */
        .marker-label-primary, .marker-label-compare {
            padding: 6px 14px; border-radius: 18px;
            font-size: 0.75rem; font-weight: bold; border: 2px solid white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.35); white-space: nowrap;
            color: white; display: inline-block; position: relative;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }
        .marker-label-primary { background: var(--bmkg-navy); }
        .marker-label-compare { background: #dc3545; }
        .marker-label-primary::after, .marker-label-compare::after {
            content: ''; position: absolute; left: 50%; bottom: -8px;
            transform: translateX(-50%); border-left: 8px solid transparent;
            border-right: 8px solid transparent;
        }
        .marker-label-primary::after { border-top: 8px solid var(--bmkg-navy); }
        .marker-label-compare::after { border-top: 8px solid #dc3545; }
        .leaflet-div-icon-custom { background: none !important; border: none !important; }
        .geo-tooltip {
            background: rgba(0, 51, 102, 0.85); color: #fff; border: none;
            border-radius: 6px; padding: 4px 10px; font-size: 12px; font-weight: 600;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        /* ===== MODE INKLUSIF ===== */
        body.cb-active { filter: contrast(1.15); }
        body.cb-active .crop-card.suitable {
            background-color: #fff !important;
            background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,90,181,0.05) 10px, rgba(0,90,181,0.05) 20px) !important;
            border: 3px solid var(--cb-blue) !important;
        }
        body.cb-active .crop-card.suitable .crop-name { color: var(--cb-blue) !important; font-weight: 900 !important; }
        body.cb-active .badge.bg-success { background-color: var(--cb-blue) !important; border: 2px solid var(--cb-blue) !important; border-radius: 0 !important; }
        body.cb-active .badge.bg-danger { background-color: #fff !important; color: var(--cb-red) !important; border: 2px dashed var(--cb-red) !important; border-radius: 20px !important; }

        /* ===== SCROLLBAR CUSTOM ===== */
        .param-summary-panel::-webkit-scrollbar,
        .crop-grid::-webkit-scrollbar,
        .table-scroll-wrapper::-webkit-scrollbar,
        .tips-scroll::-webkit-scrollbar { width: 5px; }
        .param-summary-panel::-webkit-scrollbar-thumb,
        .crop-grid::-webkit-scrollbar-thumb,
        .table-scroll-wrapper::-webkit-scrollbar-thumb,
        .tips-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            #map { height: 300px; }
            .param-summary-panel { max-height: 350px; }
            .crop-grid { grid-template-columns: repeat(2, 1fr); }
            .chart-line-container { height: 220px; }
            .chart-small-container { height: 180px; }
        }
        @media (max-width: 768px) {
            .navbar-bmkg { padding: 10px 15px; }
            .nav-text-long { display: none; }
            .btn-text { display: none; }
            .crop-grid { grid-template-columns: 1fr; }
            .param-tabs { gap: 4px; }
            .param-tab { padding: 5px 10px; font-size: 0.7rem; }
            .section-title { font-size: 0.9rem; }
            .ringkasan-row { flex-direction: column; }
            .ringkasan-item { border-right: none; border-bottom: 1px solid #e9eef4; }
            .ringkasan-tahun { width: 100%; justify-content: center; }
            .filter-form-area { padding: 14px 16px 10px; }
        }

        @media print {
            .navbar-bmkg, .filter-card, .leaflet-control-container, #pilihBulan, .param-tabs { display: none !important; }
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #eee; }
            #map { height: 350px !important; }
        }
    </style>
</head>
<body>

{{-- ============================== NAVBAR ============================== --}}
<nav class="navbar-bmkg mb-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="https://www.bmkg.go.id/asset/img/logo/logo-bmkg.png" alt="Logo" height="40" class="me-2">
            <div>
                <h6 class="m-0 fw-bold" style="font-size: 0.85rem;">BMKG SUMATERA UTARA</h6>
                <p class="m-0 small opacity-75 nav-text-long" style="font-size: 0.65rem;">Sistem Analisis Agro-Klimatologi</p>
            </div>
        </div>
        <div class="d-flex gap-1">
            <button onclick="toggleInclusiveMode()" class="btn btn-warning btn-sm fw-bold border-dark shadow-sm">
                <i class="fas fa-eye"></i> <span class="btn-text">MODE INKLUSIF</span>
            </button>
            <button onclick="window.print()" class="btn btn-light btn-sm fw-bold shadow-sm">
                <i class="fas fa-file-pdf text-danger"></i> <span class="btn-text">EKSPOR</span>
            </button>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">

    {{-- ============================== FILTER CARD ============================== --}}
    <div class="filter-card">
        <div class="filter-form-area">
            <form action="/" method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="parameter" id="hiddenParameter" value="{{ $parameter }}">

                <div class="col-6 col-md-3">
                    <div class="filter-label"><span class="dot" style="background: var(--bmkg-navy);"></span> Wilayah Utama</div>
                    <select name="kabupaten" id="selectWilayahUtama" class="form-select filter-select">
                        <option value="Semua Wilayah" {{ $kabupaten == 'Semua Wilayah' ? 'selected' : '' }}>Seluruh Sumut</option>
                        @foreach($daftarKabupaten as $kb)
                            <option value="{{ $kb->kabupaten }}" {{ $kabupaten == $kb->kabupaten ? 'selected' : '' }}>{{ $kb->kabupaten }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <div class="filter-label" style="color: #dc2626;"><span class="dot" style="background: #ef4444;"></span> Bandingkan Wilayah</div>
                    <select name="kabupaten2" id="selectWilayahPembanding" class="form-select filter-select compare-select" onchange="updateRekomendasi()">
                        <option value="None">-- Pilih Pembanding --</option>
                        @foreach($daftarKabupaten as $kb)
                            @if($kb->kabupaten != $kabupaten)
                            <option value="{{ $kb->kabupaten }}" {{ (isset($kabupaten2) && $kabupaten2 == $kb->kabupaten) ? 'selected' : '' }}>{{ $kb->kabupaten }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-2">
                    <div class="filter-label"><span class="dot" style="background: #64748b;"></span> Tahun</div>
                    <select name="tahun" class="form-select filter-select">
                        @foreach($daftarTahun as $th)
                            <option value="{{ $th->tahun }}" {{ $tahun == $th->tahun ? 'selected' : '' }}>{{ $th->tahun }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-2">
                    <div class="filter-label" style="visibility:hidden;">_</div>
                    <button type="submit" class="btn btn-primary w-100 btn-proses">
                        <i class="fas fa-sync-alt me-1"></i> PROSES
                    </button>
                </div>
            </form>
        </div>

        {{-- Row 2: Ringkasan Indikator --}}
        <div class="ringkasan-row">
            <div class="ringkasan-item">
                <span class="ringkasan-dot" style="background: #0066cc;"></span>
                <div>
                    <span class="ri-label">Curah Hujan</span>
                    <span class="ri-value" id="badgeCHVal" style="color: #0066cc;">-</span>
                </div>
            </div>
            <div class="ringkasan-item">
                <span class="ringkasan-dot" style="background: #ef4444;"></span>
                <div>
                    <span class="ri-label">Suhu Rata-rata</span>
                    <span class="ri-value" id="badgeSuhuVal" style="color: #ef4444;">-</span>
                </div>
            </div>
            <div class="ringkasan-item">
                <span class="ringkasan-dot" style="background: #10b981;"></span>
                <div>
                    <span class="ri-label">Kelembapan</span>
                    <span class="ri-value" id="badgeLembapVal" style="color: #10b981;">-</span>
                </div>
            </div>
            <div class="ringkasan-item">
                <span class="ringkasan-dot" style="background: #f59e0b;"></span>
                <div>
                    <span class="ri-label">S.Ferguson (B/K)</span>
                    <span class="ri-value" id="badgeFergusonVal" style="color: #b45309;">-</span>
                </div>
            </div>
            <div class="ringkasan-tahun">
                <i class="fas fa-database" style="opacity:0.7;"></i> Data {{ $tahun }}
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SECTION 1 — KONDISI IKLIM                                       --}}
    {{-- ================================================================ --}}
    <div class="section-block">
        <div class="section-header">
            <div class="section-number">01</div>
            <div>
                <h5 class="section-title">Kondisi Iklim</h5>
                <p class="section-subtitle">Peta lokasi & ringkasan 3 parameter utama — {{ $kabupaten }}, Tahun {{ $tahun }}</p>
            </div>
        </div>

        <div class="row g-3">
            {{-- LEFT: Peta + Stat Cards --}}
            <div class="col-lg-7 col-peta">
                <div class="card p-2 mb-3 map-card">
                    <div id="map"></div>
                </div>
                <div class="row g-2 flex-shrink-0">
                    <div class="col-4">
                        <div class="stat-card">
                            <span class="stat-label">Maksimum</span>
                            <span class="stat-value" id="stMax">-</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card" style="border-left-color: #ef4444;">
                            <span class="stat-label">Minimum</span>
                            <span class="stat-value" id="stMin">-</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card" style="border-left-color: #10b981;">
                            <span class="stat-label" id="labelIndikator">S.Ferguson (B/K)</span>
                            <span class="stat-value" id="stInd">-</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Ringkasan 3 Parameter --}}
            <div class="col-lg-5">
                <div class="card p-3 h-100">
                    <div class="card-header-title"><i class="fas fa-chart-pie text-primary"></i> Ringkasan 3 Parameter Iklim
                        <span class="ms-auto badge bg-light text-muted fw-normal" style="font-size:0.6rem;">Rerata Bulanan {{ $tahun }}</span>
                    </div>
                    <div class="param-summary-panel" id="paramSummaryPanel">
                        {{-- Populated by JS --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SECTION 2 — TREN IKLIM                                          --}}
    {{-- ================================================================ --}}
    <div class="section-block">
        <div class="section-header">
            <div class="section-number">02</div>
            <div>
                <h5 class="section-title">Tren Iklim</h5>
                <p class="section-subtitle">Grafik perbandingan data aktual vs normal baseline (2015–2025)</p>
            </div>
        </div>

        <div class="card p-3">
            <div class="param-tabs">
                <button type="button" class="param-tab{{ $parameter == 'curah_hujan' ? ' active' : '' }}" data-param="curah_hujan" onclick="switchParameter('curah_hujan')">💧 Curah Hujan</button>
                <button type="button" class="param-tab{{ $parameter == 'suhu' ? ' active' : '' }}" data-param="suhu" onclick="switchParameter('suhu')">🌡️ Suhu</button>
                <button type="button" class="param-tab{{ $parameter == 'kelembapan' ? ' active' : '' }}" data-param="kelembapan" onclick="switchParameter('kelembapan')">☁️ Kelembapan</button>
            </div>

            {{-- Line Chart (large) --}}
            <div class="chart-line-container mb-3">
                <canvas id="lineChart"></canvas>
            </div>

            {{-- Bar + Area side by side --}}
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="chart-small-container">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-small-container">
                        <canvas id="areaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SECTION 3 — REKOMENDASI TANAM                                   --}}
    {{-- ================================================================ --}}
    <div class="section-block">
        <div class="section-header">
            <div class="section-number">03</div>
            <div>
                <h5 class="section-title">Apa Yang Bisa Ditanam?</h5>
                <p class="section-subtitle">Rekomendasi komoditas berdasarkan 3 parameter iklim sekaligus</p>
            </div>
        </div>

        {{-- Crop Cards --}}
        <div class="card p-3 mb-3 border-success" style="border-width: 2px;">
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <div class="card-header-title m-0 border-0 pb-0 text-success"><i class="fas fa-seedling"></i> Rekomendasi Komoditas</div>
                @php $bulanArr = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; @endphp
                <select id="pilihBulan" class="form-select form-select-sm w-auto border-success text-success fw-bold shadow-sm" onchange="updateRekomendasi()">
                    @foreach($bulanArr as $m => $name)
                        <option value="{{ $m }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="crop-grid" id="cropList"></div>
        </div>

        {{-- Tabel Analisis Detail --}}
        <div class="card p-3">
            <div class="card-header-title"><i class="fas fa-list-check text-success"></i> Tabel Analisis Detail — Syarat Tanam 3 Parameter</div>
            <div class="table-scroll-wrapper">
                <table class="table table-sm table-hover table-custom mb-0 table-bordered">
                    <thead class="table-dark text-center sticky-top">
                        <tr id="tableHeaderRow"></tr>
                    </thead>
                    <tbody id="thresholdTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SECTION 4 — PANDUAN & PERINGATAN                                --}}
    {{-- ================================================================ --}}
    <div class="section-block">
        <div class="section-header">
            <div class="section-number">04</div>
            <div>
                <h5 class="section-title">Panduan & Peringatan</h5>
                <p class="section-subtitle">Tips keamanan tanam, saran perawatan, dan kalender aktivitas</p>
            </div>
        </div>

        {{-- Warning Cards Row --}}
        <div class="row g-2 mb-3" id="warningCardsRow">
            {{-- Populated by JS: 3 warning cards for each param status --}}
        </div>

       {{-- Saran + Kalender Dibuat 1 Kolom Full --}}
        <div class="row">
            <div class="col-12">
                <div class="card p-4 border-start border-info border-4 shadow-sm">
                    <div class="card-header-title mb-3">
                        <i class="fas fa-clipboard-list text-primary"></i> Saran Perawatan & Kalender Lahan Bulan Ini
                    </div>
                    <div class="mb-3 px-3 py-2 bg-light rounded" style="font-size: 0.75rem; color: #475569; border: 1px solid #e2e8f0;">
                        <b><i class="fas fa-info-circle text-info"></i> Info Penting:</b> Rekomendasi mitigasi di bawah ini disusun berdasarkan <b>3 parameter iklim sekaligus</b> (CH, T, & RH) pada bulan yang Anda pilih di atas. Selalu cek prakiraan cuaca harian BMKG saat akan mengeksekusi lahan.
                    </div>
                    <div class="tips-scroll" style="max-height: 350px; overflow-y: auto; padding-right: 10px;">
                        <ul class="list-group list-group-flush small" id="calendarList"></ul>
                    </div>
                </div>
            </div>
        </div>
        {{-- Catatan Footer --}}
        <div class="mt-3 px-3 py-2 bg-white rounded-3 border" style="font-size: 0.65rem; color: #94a3b8;">
            <i class="fas fa-exclamation-triangle text-warning me-1"></i>
            <b>Catatan:</b> Data klimatologi yang ditampilkan merupakan hasil pengolahan data historis BMKG Sumut.
            Gunakan sebagai panduan awal — Keberhasilan panen tetap bergantung pada kondisi aktual tanah, kualitas bibit, dan pemeliharaan lahan secara langsung.
        </div>
    </div>

</div>

{{-- ============================== FOOTER ============================== --}}
<footer class="footer-bmkg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <img src="https://www.bmkg.go.id/asset/img/logo/logo-bmkg.png" alt="BMKG" height="45" class="mb-2">
                <div class="small text-muted font-monospace">BADAN METEOROLOGI KLIMATOLOGI DAN GEOFISIKA</div>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="small text-muted mb-0">Seluruh data hasil analisis otomatis sistem agroklimatologi.</p>
                <div class="fw-bold" style="color: var(--bmkg-navy);">STAKLIM SUMATERA UTARA &copy; 2026</div>
            </div>
        </div>
    </div>
</footer>

{{-- ============================== SCRIPTS ============================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // ============================================================
    //  1. DATA PREPARATION — SEMUA 3 PARAMETER SEKALIGUS (REAL DB)
    // ============================================================
    const labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    // Data Utama — dari DB
    const dataHujan  = new Array(12).fill(0);
    const dataSuhu   = new Array(12).fill(0);
    const dataLembap = new Array(12).fill(0);
    @foreach($dataRaw as $item)
        dataHujan[{{ $item->bulan - 1 }}]  = {{ number_format($item->curah_hujan, 2, '.', '') }};
        dataSuhu[{{ $item->bulan - 1 }}]   = {{ number_format($item->suhu, 2, '.', '') }};
        dataLembap[{{ $item->bulan - 1 }}] = {{ number_format($item->kelembapan, 2, '.', '') }};
    @endforeach

    // Normal Baseline (2015-2025) — dari DB
    const normalHujan  = new Array(12).fill(0);
    const normalSuhu   = new Array(12).fill(0);
    const normalLembap = new Array(12).fill(0);
    @foreach($dataNormal as $item)
        normalHujan[{{ $item->bulan - 1 }}]  = {{ number_format($item->normal_hujan, 2, '.', '') }};
        normalSuhu[{{ $item->bulan - 1 }}]   = {{ number_format($item->normal_suhu, 2, '.', '') }};
        normalLembap[{{ $item->bulan - 1 }}] = {{ number_format($item->normal_kelembapan, 2, '.', '') }};
    @endforeach

    // Data Pembanding — dari DB
    const compareHujan  = new Array(12).fill(0);
    const compareSuhu   = new Array(12).fill(0);
    const compareLembap = new Array(12).fill(0);
    @if(isset($dataPembanding) && count($dataPembanding) > 0)
        @foreach($dataPembanding as $item)
            compareHujan[{{ $item->bulan - 1 }}]  = {{ number_format($item->curah_hujan, 2, '.', '') }};
            compareSuhu[{{ $item->bulan - 1 }}]   = {{ number_format($item->suhu, 2, '.', '') }};
            compareLembap[{{ $item->bulan - 1 }}] = {{ number_format($item->kelembapan, 2, '.', '') }};
        @endforeach
    @endif

    // Config per parameter
    const paramConfig = {
        curah_hujan: { values: dataHujan, normal: normalHujan, compare: compareHujan, unit: ' mm', color: '#0066cc', label: 'Curah Hujan', icon: '💧', max: 500 },
        suhu:        { values: dataSuhu,  normal: normalSuhu,  compare: compareSuhu,  unit: ' °C', color: '#ef4444', label: 'Suhu',        icon: '🌡️', max: 40  },
        kelembapan:  { values: dataLembap, normal: normalLembap, compare: compareLembap, unit: ' %', color: '#10b981', label: 'Kelembapan', icon: '☁️', max: 100 }
    };

    let activeParam = "{{ $parameter }}";
    function getActive() { return paramConfig[activeParam]; }

    const curKabupatenName = "{{ $kabupaten }}";
    const cmpKabupatenName = "{{ $kabupaten2 ?? 'None' }}";
    const isServerComparing = cmpKabupatenName !== 'None';

    // ============================================================
    //  1b. SINKRONISASI DROPDOWN — Cegah pilih wilayah yang sama
    // ============================================================
    (function() {
        const selUtama = document.getElementById('selectWilayahUtama');
        const selCmp   = document.getElementById('selectWilayahPembanding');
        if (!selUtama || !selCmp) return;

        // Simpan semua opsi pembanding asli (clone)
        const allCmpOptions = Array.from(selCmp.querySelectorAll('option')).map(o => o.cloneNode(true));

        function syncPembanding() {
            const utamaVal = selUtama.value;
            const currentCmpVal = selCmp.value;

            // Kosongkan & rebuild
            selCmp.innerHTML = '';
            allCmpOptions.forEach(opt => {
                // Selalu masukkan "-- Pilih Pembanding --" dan opsi selain yg dipilih di utama
                if (opt.value === 'None' || opt.value !== utamaVal) {
                    const clone = opt.cloneNode(true);
                    // Pertahankan selected sebelumnya jika masih valid
                    clone.selected = (clone.value === currentCmpVal && clone.value !== utamaVal);
                    selCmp.appendChild(clone);
                }
            });

            // Jika pembanding sebelumnya = utama yg baru dipilih, reset ke None
            if (currentCmpVal === utamaVal) {
                selCmp.value = 'None';
            }
        }

        selUtama.addEventListener('change', syncPembanding);
        // Jalankan sekali saat load untuk memastikan konsisten
        syncPembanding();
    })();

    // ============================================================
    //  2. RINGKASAN BADGES (Filter card row 2)
    // ============================================================
    function updateBadges() {
        const avgH = dataHujan.reduce((a, b) => a + b, 0) / 12;
        const avgS = dataSuhu.reduce((a, b) => a + b, 0) / 12;
        const avgL = dataLembap.reduce((a, b) => a + b, 0) / 12;

        document.getElementById('badgeCHVal').innerText = avgH.toFixed(1) + ' mm';
        document.getElementById('badgeSuhuVal').innerText = avgS.toFixed(1) + ' °C';
        document.getElementById('badgeLembapVal').innerText = avgL.toFixed(1) + ' %';

        const bBasah = dataHujan.filter(v => v > 100).length;
        const bKering = dataHujan.filter(v => v < 60).length;
        document.getElementById('badgeFergusonVal').innerText = `${bBasah}B / ${bKering}K`;
    }

    // ============================================================
    //  3. STATS UPDATE (Max / Min / Indikator)
    // ============================================================
    function updateStats() {
        const d = getActive();
        const vals = d.values;

        document.getElementById('stMax').innerText = Math.max(...vals).toFixed(1) + d.unit;
        const minVals = vals.filter(v => v > 0);
        document.getElementById('stMin').innerText = (minVals.length > 0 ? Math.min(...minVals) : 0).toFixed(1) + d.unit;

        if (activeParam === 'curah_hujan') {
            const bBasah = vals.filter(v => v > 100).length;
            const bKering = vals.filter(v => v < 60).length;
            document.getElementById('labelIndikator').innerText = "S.Ferguson (B/K)";
            document.getElementById('stInd').innerHTML = `${bBasah}B / ${bKering}K`;
        } else if (activeParam === 'suhu') {
            const avg = vals.reduce((a, b) => a + b, 0) / 12;
            document.getElementById('labelIndikator').innerText = "Status Suhu";
            document.getElementById('stInd').innerText = avg > 27 ? "Panas" : "Normal";
        } else {
            const avg = vals.reduce((a, b) => a + b, 0) / 12;
            document.getElementById('labelIndikator').innerText = "Status Kelembapan";
            document.getElementById('stInd').innerText = avg > 80 ? "Sangat Lembap" : (avg > 70 ? "Lembap" : "Normal");
        }
    }

    // ============================================================
    //  4. RINGKASAN 3 PARAMETER PANEL (Section 1, right side)
    // ============================================================
    function updateParamSummary() {
        const panel = document.getElementById('paramSummaryPanel');
        if (!panel) return;

        const isComparing = isServerComparing;
        let html = '';

        Object.keys(paramConfig).forEach(key => {
            const cfg = paramConfig[key];
            const avg = cfg.values.reduce((a, b) => a + b, 0) / 12;
            const avgNormal = cfg.normal.reduce((a, b) => a + b, 0) / 12;
            const avgCmp = isComparing ? cfg.compare.reduce((a, b) => a + b, 0) / 12 : 0;
            const barMax = cfg.max;

            // Determine status
            let status = '', statusClass = '';
            const diff = avgNormal > 0 ? ((avg - avgNormal) / avgNormal * 100) : 0;
            if (Math.abs(diff) < 15) { status = 'Normal'; statusClass = 'status-normal'; }
            else if (diff >= 15) {
                status = key === 'curah_hujan' ? 'Hujan Tinggi' : (key === 'suhu' ? 'Panas' : 'Sangat Lembap');
                statusClass = 'status-warning';
            } else {
                status = key === 'curah_hujan' ? 'Kemarau' : (key === 'suhu' ? 'Sejuk' : 'Kering');
                statusClass = key === 'curah_hujan' ? 'status-danger' : 'status-normal';
            }

            const pctMain = Math.min((avg / barMax) * 100, 100);
            const pctNormal = Math.min((avgNormal / barMax) * 100, 100);
            const pctCmp = isComparing ? Math.min((avgCmp / barMax) * 100, 100) : 0;

            html += `
            <div class="param-summary-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="param-icon">${cfg.icon}</span>
                        <span class="param-name">${cfg.label}</span>
                    </div>
                    <span class="param-status ${statusClass}">${status}</span>
                </div>

                <!-- Wilayah Utama -->
                <div class="d-flex justify-content-between align-items-center" style="font-size: 0.72rem;">
                    <span class="fw-bold" style="color: var(--bmkg-navy);">📍 ${curKabupatenName}</span>
                    <span class="param-main-value" style="color: ${cfg.color};">${avg.toFixed(1)}${cfg.unit}</span>
                </div>
                <div class="param-bar-track">
                    <div class="param-bar-fill" style="width: ${pctMain}%; background: ${cfg.color};"></div>
                </div>

                ${isComparing ? `
                <!-- Wilayah Pembanding -->
                <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.72rem;">
                    <span class="fw-bold" style="color: var(--compare-color);">📍 ${cmpKabupatenName}</span>
                    <span class="fw-bold" style="color: var(--compare-color); font-size: 1rem;">${avgCmp.toFixed(1)}${cfg.unit}</span>
                </div>
                <div class="param-bar-track">
                    <div class="param-bar-fill" style="width: ${pctCmp}%; background: var(--compare-color);"></div>
                </div>
                ` : ''}

                <!-- Normal Baseline -->
                <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.68rem; color: #94a3b8;">
                    <span><i class="fas fa-chart-line"></i> Normal (2015–2025)</span>
                    <span class="fw-bold">${avgNormal.toFixed(1)}${cfg.unit}</span>
                </div>
                <div class="param-bar-track" style="height: 4px;">
                    <div class="param-bar-fill" style="width: ${pctNormal}%; background: #94a3b8;"></div>
                </div>

                <!-- Deviation -->
                <div class="text-end mt-1" style="font-size: 0.62rem; color: ${diff > 0 ? '#ef4444' : '#10b981'};">
                    ${diff > 0 ? '▲' : '▼'} ${Math.abs(diff).toFixed(1)}% dari normal
                </div>
            </div>`;
        });

        panel.innerHTML = html;
    }

    // ============================================================
    //  5. WARNING CARDS (Section 4 top row)
    // ============================================================
    function updateWarningCards() {
        const row = document.getElementById('warningCardsRow');
        if (!row) return;

        const bulanIdx = parseInt(document.getElementById('pilihBulan')?.value) || 0;
        const vH = Number(dataHujan[bulanIdx]);
        const vS = Number(dataSuhu[bulanIdx]);
        const vL = Number(dataLembap[bulanIdx]);

        let html = '';

        // Curah Hujan card
        let hClass = 'warning-success', hIcon = 'fa-check-circle text-success', hTitle = 'Curah Hujan Normal', hDesc = `${vH.toFixed(0)} mm — kondisi ideal untuk aktivitas tanam.`;
        if (vH > 200) { hClass = 'warning-danger'; hIcon = 'fa-exclamation-triangle text-danger'; hTitle = 'Curah Hujan Tinggi!'; hDesc = `${vH.toFixed(0)} mm — waspada banjir & genangan di lahan.`; }
        else if (vH < 60) { hClass = 'warning-warning'; hIcon = 'fa-sun text-warning'; hTitle = 'Curah Hujan Rendah'; hDesc = `${vH.toFixed(0)} mm — potensi kekeringan, siapkan irigasi.`; }

        html += `<div class="col-md-4"><div class="warning-card ${hClass}"><div class="d-flex align-items-center gap-2 mb-1"><i class="fas ${hIcon}"></i><b style="font-size: 0.8rem;">💧 ${hTitle}</b></div><p class="mb-0" style="font-size: 0.72rem; color: #475569;">${hDesc}</p></div></div>`;

        // Suhu card
        let sClass = 'warning-success', sIcon = 'fa-check-circle text-success', sTitle = 'Suhu Normal', sDesc = `${vS.toFixed(1)}°C — suhu ideal untuk pertumbuhan tanaman.`;
        if (vS > 30) { sClass = 'warning-danger'; sIcon = 'fa-fire text-danger'; sTitle = 'Suhu Tinggi!'; sDesc = `${vS.toFixed(1)}°C — tanaman rawan stres panas, pasang naungan.`; }
        else if (vS < 20) { sClass = 'warning-info'; sIcon = 'fa-snowflake text-info'; sTitle = 'Suhu Rendah'; sDesc = `${vS.toFixed(1)}°C — pertumbuhan lambat, gunakan mulsa.`; }

        html += `<div class="col-md-4"><div class="warning-card ${sClass}"><div class="d-flex align-items-center gap-2 mb-1"><i class="fas ${sIcon}"></i><b style="font-size: 0.8rem;">🌡️ ${sTitle}</b></div><p class="mb-0" style="font-size: 0.72rem; color: #475569;">${sDesc}</p></div></div>`;

        // Kelembapan card
        let lClass = 'warning-success', lIcon = 'fa-check-circle text-success', lTitle = 'Kelembapan Normal', lDesc = `${vL.toFixed(0)}% — kelembapan seimbang untuk tanaman.`;
        if (vL > 85) { lClass = 'warning-warning'; lIcon = 'fa-cloud text-warning'; lTitle = 'Kelembapan Tinggi'; lDesc = `${vL.toFixed(0)}% — risiko serangan jamur meningkat.`; }
        else if (vL < 55) { lClass = 'warning-warning'; lIcon = 'fa-wind text-warning'; lTitle = 'Udara Kering'; lDesc = `${vL.toFixed(0)}% — tanaman mudah layu, tingkatkan penyiraman.`; }

        html += `<div class="col-md-4"><div class="warning-card ${lClass}"><div class="d-flex align-items-center gap-2 mb-1"><i class="fas ${lIcon}"></i><b style="font-size: 0.8rem;">☁️ ${lTitle}</b></div><p class="mb-0" style="font-size: 0.72rem; color: #475569;">${lDesc}</p></div></div>`;

        row.innerHTML = html;
    }

    // ============================================================
    //  6. CHARTS
    // ============================================================
    const commonOpts = {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    };

    function buildLineDatasets() {
        const d = getActive();
        const isComparing = d.compare.some(v => v !== 0);
        let ds = [
            { label: '{{ $kabupaten }}', data: [...d.values], borderColor: d.color, tension: 0.4, borderWidth: 3, pointRadius: 5, pointBackgroundColor: d.color },
            { label: 'Normal (2015–2025)', data: [...d.normal], borderColor: 'black', borderDash: [10, 6], pointRadius: 4, pointStyle: 'triangle', pointBackgroundColor: '#ff6600', fill: false, borderWidth: 2.5, tension: 0.4 }
        ];
        if (isComparing) {
            ds.push({ label: '{{ $kabupaten2 !== "None" ? $kabupaten2 : "" }}', data: [...d.compare], borderColor: '#dc3545', tension: 0.4, borderWidth: 2.5, pointStyle: 'rect', pointRadius: 5, pointBackgroundColor: '#dc3545' });
        }
        return ds;
    }

    const d0 = getActive();
    window.myLineChart = new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: { labels, datasets: buildLineDatasets() },
        options: {
            ...commonOpts,
            plugins: {
                legend: { display: true, position: 'top', labels: { usePointStyle: true, font: { size: 11 }, padding: 16 } }
            }
        }
    });
    window.myBarChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: { labels, datasets: [{ label: d0.label, data: [...d0.values], backgroundColor: d0.color + '70', borderColor: d0.color, borderWidth: 1, borderRadius: 4 }] },
        options: { ...commonOpts, plugins: { legend: { display: true, position: 'top', labels: { font: { size: 10 } } } } }
    });
    window.myAreaChart = new Chart(document.getElementById('areaChart'), {
        type: 'line',
        data: { labels, datasets: [{ label: 'Distribusi ' + d0.label, data: [...d0.values], borderColor: d0.color, backgroundColor: d0.color + '15', fill: true, tension: 0.3, pointRadius: 3 }] },
        options: { ...commonOpts, plugins: { legend: { display: true, position: 'top', labels: { font: { size: 10 } } } } }
    });

    function updateCharts() {
        const d = getActive();
        // Line
        window.myLineChart.data.datasets = buildLineDatasets();
        window.myLineChart.update();
        // Bar
        window.myBarChart.data.datasets[0].data = [...d.values];
        window.myBarChart.data.datasets[0].backgroundColor = d.color + '70';
        window.myBarChart.data.datasets[0].borderColor = d.color;
        window.myBarChart.data.datasets[0].label = d.label;
        window.myBarChart.update();
        // Area
        window.myAreaChart.data.datasets[0].data = [...d.values];
        window.myAreaChart.data.datasets[0].borderColor = d.color;
        window.myAreaChart.data.datasets[0].backgroundColor = d.color + '15';
        window.myAreaChart.data.datasets[0].label = 'Distribusi ' + d.label;
        window.myAreaChart.update();
    }

    // ============================================================
    //  7. PARAMETER TAB SWITCHING (No page reload!)
    // ============================================================
    function switchParameter(param) {
        activeParam = param;
        document.querySelectorAll('.param-tab').forEach(t => t.classList.remove('active'));
        const btn = document.querySelector(`.param-tab[data-param="${param}"]`);
        if (btn) btn.classList.add('active');
        document.getElementById('hiddenParameter').value = param;
        updateStats();
        updateCharts();
    }

    // ============================================================
    //  8. MODE INKLUSIF (Colorblind Toggle)
    // ============================================================
    let isInclusiveMode = false;
    function toggleInclusiveMode() {
        isInclusiveMode = !isInclusiveMode;
        document.body.classList.toggle('cb-active', isInclusiveMode);
        updateCharts();
    }

    // ============================================================
    //  9. PETA LEAFLET — MULTI MARKER + INFO
    // ============================================================
    const latUtama = {{ $lokasiTerpilih->lat ?? 2.1154 }};
    const lngUtama = {{ $lokasiTerpilih->lng ?? 99.5451 }};

    const osm       = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
    const satellite  = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
    const terrain    = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');
    const map = L.map('map', { center: [latUtama, lngUtama], zoom: 9, layers: [osm] });
    L.control.layers({ "Jalan": osm, "Satelit": satellite, "Topografi": terrain }).addTo(map);

    // Rata-rata tahunan semua parameter (untuk popup)
    const avgHujan  = dataHujan.reduce((a, b) => a + b, 0) / 12;
    const avgSuhu   = dataSuhu.reduce((a, b) => a + b, 0) / 12;
    const avgLembap = dataLembap.reduce((a, b) => a + b, 0) / 12;
    const avgNormalHujan  = normalHujan.reduce((a, b) => a + b, 0) / 12;
    const avgNormalSuhu   = normalSuhu.reduce((a, b) => a + b, 0) / 12;
    const avgNormalLembap = normalLembap.reduce((a, b) => a + b, 0) / 12;

    // Marker Utama
    const iconUtama = L.divIcon({
        className: 'leaflet-div-icon-custom',
        html: '<div class="marker-label-primary"><i class="fas fa-location-dot"></i> {{ $kabupaten }}</div>',
        iconSize: null,
        iconAnchor: [0, 36]
    });

    L.marker([latUtama, lngUtama], { icon: iconUtama }).addTo(map).bindPopup(`
        <div style="text-align:center; min-width:240px">
            <h6 class="mb-1" style="color:var(--bmkg-navy); font-size:0.9rem;">📍 {{ $kabupaten }}</h6>
            <small class="text-muted">Rerata Tahun {{ $tahun }}</small>
            <div style="background:#f1f5f9; padding:10px; border-radius:8px; margin:8px 0; text-align:left; font-size:0.8rem;">
                <div class="mb-1">💧 <b>Curah Hujan:</b> <span style="color:#0066cc;">${avgHujan.toFixed(1)} mm</span></div>
                <div class="mb-1">🌡️ <b>Suhu:</b> <span style="color:#ef4444;">${avgSuhu.toFixed(1)} °C</span></div>
                <div>☁️ <b>Kelembapan:</b> <span style="color:#10b981;">${avgLembap.toFixed(1)} %</span></div>
            </div>
            <div style="font-size:0.7rem; background:#e8f5e9; padding:6px; border-radius:6px;">
                <b>Normal (2015–2025):</b><br>
                💧 ${avgNormalHujan.toFixed(1)} mm &nbsp;|&nbsp; 🌡️ ${avgNormalSuhu.toFixed(1)} °C &nbsp;|&nbsp; ☁️ ${avgNormalLembap.toFixed(1)} %
            </div>
            <div style="font-size:0.65rem; margin-top:6px; color:#94a3b8;">📌 ${latUtama.toFixed(4)}°N, ${lngUtama.toFixed(4)}°E</div>
        </div>
    `).openPopup();

    // Marker Pembanding
    @if($lokasiPembanding)
    const latCmp = {{ $lokasiPembanding->lat }};
    const lngCmp = {{ $lokasiPembanding->lng }};
    const avgCmpHujan  = compareHujan.reduce((a, b) => a + b, 0) / 12;
    const avgCmpSuhu   = compareSuhu.reduce((a, b) => a + b, 0) / 12;
    const avgCmpLembap = compareLembap.reduce((a, b) => a + b, 0) / 12;

    const iconCmp = L.divIcon({
        className: 'leaflet-div-icon-custom',
        html: '<div class="marker-label-compare"><i class="fas fa-location-dot"></i> {{ $kabupaten2 }}</div>',
        iconSize: null,
        iconAnchor: [0, 36]
    });

    L.marker([latCmp, lngCmp], { icon: iconCmp }).addTo(map).bindPopup(`
        <div style="text-align:center; min-width:240px">
            <h6 class="mb-1" style="color:#dc3545; font-size:0.9rem;">📍 {{ $kabupaten2 }}</h6>
            <small class="text-muted">Rerata Tahun {{ $tahun }} (Pembanding)</small>
            <div style="background:#fff5f5; padding:10px; border-radius:8px; margin:8px 0; text-align:left; font-size:0.8rem;">
                <div class="mb-1">💧 <b>Curah Hujan:</b> <span style="color:#0066cc;">${avgCmpHujan.toFixed(1)} mm</span></div>
                <div class="mb-1">🌡️ <b>Suhu:</b> <span style="color:#ef4444;">${avgCmpSuhu.toFixed(1)} °C</span></div>
                <div>☁️ <b>Kelembapan:</b> <span style="color:#10b981;">${avgCmpLembap.toFixed(1)} %</span></div>
            </div>
            <div style="font-size:0.65rem; margin-top:6px; color:#94a3b8;">📌 ${latCmp.toFixed(4)}°N, ${lngCmp.toFixed(4)}°E</div>
        </div>
    `);

    map.fitBounds([[latUtama, lngUtama], [latCmp, lngCmp]], { padding: [60, 60], maxZoom: 10 });
    @endif

    // ============================================================
    //  9b. GEOJSON POLYGON BOUNDARIES
    // ============================================================
    let geoLayer = null;
    fetch('/data/sumut-kabupaten.geojson')
        .then(r => r.json())
        .then(geoData => {
            const utamaName = @json($kabupaten);
            const cmpName = @json($kabupaten2 ?? 'None');

            geoLayer = L.geoJSON(geoData, {
                style: function(feature) {
                    const name = feature.properties.name;
                    if (name === utamaName) {
                        return {
                            color: '#003366', weight: 6, opacity: 1,
                            fillColor: '#0066cc', fillOpacity: 0.22,
                            dashArray: null
                        };
                    } else if (name === cmpName) {
                        return {
                            color: '#dc3545', weight: 5, opacity: 1,
                            fillColor: '#dc3545', fillOpacity: 0.18,
                            dashArray: '8, 5'
                        };
                    } else {
                        return {
                            color: '#94a3b8', weight: 1.5, opacity: 0.5,
                            fillColor: '#cbd5e1', fillOpacity: 0.05,
                            dashArray: '3, 4'
                        };
                    }
                },
                onEachFeature: function(feature, layer) {
                    const name = feature.properties.name;
                    if (name === utamaName || name === cmpName) {
                        layer.bindTooltip(name, {
                            permanent: false, direction: 'center',
                            className: 'geo-tooltip'
                        });
                    }
                }
            }).addTo(map);

            // Jika "Semua Wilayah", zoom ke semua polygon
            if (utamaName === 'Semua Wilayah') {
                map.fitBounds(geoLayer.getBounds(), { padding: [30, 30] });
            }
            // Jika ada wilayah spesifik terpilih (tanpa pembanding), zoom ke polygon-nya
            else if (cmpName === 'None') {
                geoData.features.forEach(f => {
                    if (f.properties.name === utamaName) {
                        const layer = L.geoJSON(f);
                        map.fitBounds(layer.getBounds(), { padding: [40, 40], maxZoom: 11 });
                    }
                });
            }
        })
        .catch(err => console.warn('GeoJSON not loaded:', err));

    // ============================================================
    //  10. KOMODITAS DATA (Berbasis Riset Agroklimatologi)
    //      Sumber: Badan Litbang Pertanian Kementan RI, FAO EcoCrop
    // ============================================================
const crops = [
    { name: "Padi", minH: 200, maxH: 500, minT: 20, maxT: 30, minRH: 63, maxRH: 83, icon: "🌾",
      info: "Ketebalan top soil 18–22 cm. Tumbuh baik 0–1.500 m dpl.",
      rec_ok: "Curah hujan, suhu dan kelembapan memenuhi syarat tumbuh padi." },

    { name: "Jagung", minH: 85, maxH: 200, minT: 21, maxT: 34, minRH: 80, maxRH: 80, icon: "🌽",
      info: "Kedalaman olah tanah 15–20 cm. Optimal 0–600 m dpl, toleransi hingga 1.800 m dpl.",
      rec_ok: "Kondisi iklim ideal untuk budidaya jagung." },

    { name: "Kopi Robusta", minH: 125, maxH: 250, minT: 24, maxT: 30, minRH: 70, maxRH: 89, icon: "☕",
      info: "Kedalaman efektif tanah >100 cm. Tumbuh baik di dataran rendah 300–600 m dpl.",
      rec_ok: "Curah hujan, suhu dan kelembapan sesuai untuk Kopi Robusta." },

    { name: "Jahe", minH: 125, maxH: 250, minT: 25, maxT: 37, minRH: 60, maxRH: 90, icon: "🫚",
      info: "Kedalaman lubang tanam 25–30 cm.",
      rec_ok: "Iklim mendukung pertumbuhan jahe." },

    { name: "Kedelai", minH: 83, maxH: 208, minT: 20, maxT: 35, minRH: 60, maxRH: 70, icon: "🫛",
      info: "Tanah cukup dalam dan gembur (±20–30 cm), tidak tergenang air, dan jarak tanam sekitar 40 × 20 cm.",
      rec_ok: "Kondisi iklim cocok untuk kedelai." },

    { name: "Cabai Merah", minH: 50, maxH: 100, minT: 25, maxT: 27, minRH: 60, maxRH: 80, icon: "🌶️",
      info: "Kedalaman lubang tanam 5–7 cm. Adaptif di dataran rendah, medium, maupun tinggi.",
      rec_ok: "Suhu dan curah hujan ideal untuk cabai merah." },

    { name: "Kelapa Sawit", minH: 125, maxH: 250, minT: 25, maxT: 28, minRH: 70, maxRH: 90, icon: "🌴",
      info: "Sensitif terhadap bulan kering.",
      rec_ok: "Kebutuhan air, suhu dan kelembapan tercukupi." },

    { name: "Bawang Merah", minH: 20, maxH: 100, minT: 25, maxT: 32, minRH: 60, maxRH: 80, icon: "🧅",
      info: "Kedalaman tanam umbi 1 cm. Optimal 0–450 m dpl, toleransi hingga 1.000 m dpl.",
      rec_ok: "Iklim mendukung pembesaran umbi bawang merah." },

    { name: "Kacang Tanah", minH: 100, maxH: 200, minT: 25, maxT: 32, minRH: 60, maxRH: 80, icon: "🥜",
      info: "Kedalaman lubang tanam (tugal) 3–5 cm. Tumbuh optimal di dataran rendah hingga 500 m dpl",
      rec_ok: "Curah hujan, suhu dan kelembapan pas untuk kacang tanah." }
];
    // ============================================================
    //  11. UPDATE REKOMENDASI (3 parameter real)
    // ============================================================
    function updateRekomendasi() {
        try {
            const list = document.getElementById('cropList');
            const thresholdBody = document.getElementById('thresholdTableBody');
            const adviceText = document.getElementById('adviceText');
            const calendarList = document.getElementById('calendarList');
            const thRow = document.getElementById('tableHeaderRow');
            if (!list || !thresholdBody || !thRow) return;

            const bulanIdx = parseInt(document.getElementById('pilihBulan').value) || 0;

            // Nama wilayah
            const selectUtama = document.getElementById('selectWilayahUtama');
            const curKabupaten = (selectUtama && selectUtama.options.length > 0)
                ? selectUtama.options[selectUtama.selectedIndex >= 0 ? selectUtama.selectedIndex : 0].text
                : "Wilayah Utama";
            const selectCompare = document.getElementById('selectWilayahPembanding');
            const namaCompare = (selectCompare && selectCompare.options.length > 0)
                ? selectCompare.options[selectCompare.selectedIndex >= 0 ? selectCompare.selectedIndex : 0].text
                : "";
            const isComparing = selectCompare && selectCompare.value !== "None";

            // ===== HEADER TABEL — Syarat Tanam =====
            if (isComparing) {
                thRow.innerHTML = `
                    <th class="align-middle text-center" style="width:12%;">Komoditas</th>
                    <th class="align-middle text-center" style="width:16%;">Syarat Tanam</th>
                    <th class="align-middle text-center" style="background-color:var(--bmkg-navy);color:white;width:36%;">📍 ${curKabupaten}</th>
                    <th class="align-middle text-center" style="background-color:#dc3545;color:white;width:36%;">📍 ${namaCompare}</th>
                `;
            } else {
                thRow.innerHTML = `
                    <th class="align-middle text-center" style="width:12%;">Komoditas</th>
                    <th class="align-middle text-center" style="width:20%;">Syarat Tanam</th>
                    <th class="align-middle text-center" style="width:25%;">Status Kelayakan</th>
                    <th class="align-middle">Detail Evaluasi (${curKabupaten})</th>
                `;
            }

            // ===== AMBIL DATA REAL 3 PARAMETER =====
            const vHujan = Number(dataHujan[bulanIdx]);
            const vSuhu = Number(dataSuhu[bulanIdx]);
            const vLembap = Number(dataLembap[bulanIdx]);

            const vHujanCmp = isComparing ? Number(compareHujan[bulanIdx]) : 0;
            const vSuhuCmp = isComparing ? Number(compareSuhu[bulanIdx]) : 0;
            const vLembapCmp = isComparing ? Number(compareLembap[bulanIdx]) : 0;

            let html = "", tableHtml = "", calendarHtml = "";

            // ===== TIPS KEAMANAN TANAM (MULTI-PARAMETER) =====
           // ===== GABUNGAN TIPS & KALENDER =====
            calendarHtml += `<li class="list-group-item bg-transparent px-0 py-2 text-muted border-bottom" style="font-size:0.75rem;">
                <i class="fas fa-chart-bar me-2"></i><b>Kondisi Aktual Bulan Ini:</b><br> 💧 CH: ${vHujan.toFixed(0)} mm &nbsp;|&nbsp; 🌡️ T: ${vSuhu.toFixed(1)} °C &nbsp;|&nbsp; ☁️ RH: ${vLembap.toFixed(0)} %
            </li>`;

            // Tips berdasarkan curah hujan
            if (vHujan > 200) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-danger fw-bold'>⚠️ CH(mm) TINGGI</span></div>
                    <i class="fas fa-faucet-drip me-2 text-danger"></i><b>Waspada banjir. Segera bersihkan parit dan saluran drainase di sekitar lahan kebun.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-cloud-showers-heavy me-2 text-primary"></i><b>Tunda aktivitas sebar pupuk agar nutrisi tidak hanyut terbawa aliran air hujan deras.</b>
                </li>`;
            } else if (vHujan < 60) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-warning fw-bold'>⚠️ KEMARAU (CH Rendah)</span></div>
                    <i class="fas fa-water me-2 text-info"></i><b>Potensi tanah kering. Siapkan pompa air atau segera alirkan air dari sungai/sumber terdekat.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-leaf me-2 text-success"></i><b>Tutup permukaan tanah dengan jerami (mulsa) untuk mengurangi penguapan dan menjaga kelembapan.</b>
                </li>`;
            }

            // Tips berdasarkan suhu
            if (vSuhu > 30) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-danger fw-bold'>🌡️ T(oC) PANAS</span></div>
                    <i class="fas fa-sun me-2 text-danger"></i><b>Suhu ekstrem menembus ${vSuhu.toFixed(1)}°C. Pasang paranet/naungan ekstra untuk komoditas yang tidak tahan panas.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-clock me-2 text-warning"></i><b>Pindahkan jadwal penyiraman hanya pada pagi atau sore hari. Hindari menyiram di siang bolong.</b>
                </li>`;
            } else if (vSuhu < 20) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-info fw-bold'>🌡️ T(oC) DINGIN</span></div>
                    <i class="fas fa-temperature-low me-2 text-info"></i><b>Suhu tanah rendah. Gunakan mulsa plastik perak-hitam untuk membantu tanah menyerap panas matahari.</b>
                </li>`;
            }

            // Tips berdasarkan kelembapan
            if (vLembap > 85) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-warning fw-bold'>☁️ RH(%) SANGAT LEMBAP</span></div>
                    <i class="fas fa-wind me-2 text-primary"></i><b>Risiko infeksi jamur daun sangat tinggi. Perlebar jarak tanam agar sirkulasi udara lebih lancar.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-spray-can-sparkles me-2 text-success"></i><b>Segera jadwalkan penyemprotan obat anti-jamur (fungisida) secara preventif minimal seminggu sekali.</b>
                </li>`;
            } else if (vLembap < 55) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-warning fw-bold'>☁️ RH(%) UDARA KERING</span></div>
                    <i class="fas fa-droplet me-2 text-info"></i><b>Kelembapan anjlok ke ${vLembap.toFixed(0)}%. Tanaman akan sangat mudah layu. Segera tingkatkan volume dan frekuensi penyiraman harian.</b>
                </li>`;
            }

            // Jika semua parameter normal (tidak memicu if di atas)
            if (vHujan >= 60 && vHujan <= 200 && vSuhu >= 20 && vSuhu <= 30 && vLembap >= 55 && vLembap <= 85) {
                calendarHtml += `
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <div class="mb-1"><span class='text-success fw-bold'>✅ KONDISI SANGAT IDEAL</span></div>
                    <i class="fas fa-seedling me-2 text-success"></i><b>Pasokan CH, Suhu, dan RH berada pada batas optimal. Ini adalah momentum terbaik untuk mulai menanam bibit di lahan.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-vial me-2 text-primary"></i><b>Kondisi sangat aman untuk menyebar pupuk dasar maupun pupuk susulan sesuai jadwal rutin.</b>
                </li>
                <li class="list-group-item bg-transparent px-0 py-2 border-bottom text-dark">
                    <i class="fas fa-tractor me-2 text-warning"></i><b>Fokuskan perawatan pada pembersihan gulma (rumput liar) agar nutrisi pupuk terserap maksimal oleh tanaman utama.</b>
                </li>`;
            }
            // ===== EVALUASI KOMODITAS (Berbasis CH + Suhu) =====
 crops.forEach(c => {

    const isHujanOk = vHujan >= c.minH && vHujan <= c.maxH;
    const isSuhuOk  = vSuhu >= c.minT && vSuhu <= c.maxT;
    const isRHOk    = vLembap >= c.minRH && vLembap <= c.maxRH;

    const isSesuai = isHujanOk && isSuhuOk && isRHOk;

    let errorMsg = [];

    if (!isHujanOk)
        errorMsg.push(`CH ${vHujan.toFixed(0)} mm (syarat ${c.minH}–${c.maxH})`);

    if (!isSuhuOk)
        errorMsg.push(`T ${vSuhu.toFixed(1)}°C (syarat ${c.minT}–${c.maxT})`);

    if (!isRHOk)
        errorMsg.push(`RH ${vLembap.toFixed(0)}% (syarat ${c.minRH}–${c.maxRH})`);
                // --- Evaluasi Wilayah PEMBANDING ---
                let isSesuaiCmp = false, errorMsgCmp = [];
                let isHujanOkCmp = false, isSuhuOkCmp = false;

                if (isComparing) {
                    isHujanOkCmp = vHujanCmp >= c.minH && vHujanCmp <= c.maxH;
                    isSuhuOkCmp = vSuhuCmp >= c.minT && vSuhuCmp <= c.maxT;
                    isSesuaiCmp = isHujanOkCmp && isSuhuOkCmp;

                    if (!isHujanOkCmp) errorMsgCmp.push(`Curah Hujan ${vHujanCmp.toFixed(0)} mm (syarat ${c.minH}–${c.maxH})`);
                    if (!isSuhuOkCmp) errorMsgCmp.push(`Suhu ${vSuhuCmp.toFixed(1)}°C (syarat ${c.minT}–${c.maxT})`);
                }

                // ========== CROP CARDS ==========
                let cardStyle = "", bottomHtml = "";

                if (isComparing) {
                    cardStyle = (isSesuai || isSesuaiCmp) ? "suitable shadow-sm" : "opacity-75 bg-light";
                    bottomHtml = `
                    <div class="mt-2 text-start border-top pt-2" style="font-size:0.65rem;">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-truncate fw-bold text-primary" style="max-width:60%;" title="${curKabupaten}">${curKabupaten}</span>
                            <span class="${isSesuai ? 'text-success fw-bold' : 'text-danger fw-bold'}">${isSesuai ? '✓ BISA' : '✕ TIDAK'}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-truncate fw-bold text-danger" style="max-width:60%;" title="${namaCompare}">${namaCompare}</span>
                            <span class="${isSesuaiCmp ? 'text-success fw-bold' : 'text-danger fw-bold'}">${isSesuaiCmp ? '✓ BISA' : '✕ TIDAK'}</span>
                        </div>
                    </div>`;
                } else {
                    cardStyle = isSesuai ? "suitable shadow-sm border-success" : "opacity-75 bg-light";
                    bottomHtml = `
                    <div class="mt-2">
                        <span class="badge ${isSesuai ? 'bg-success' : 'bg-danger'} w-100 py-2" style="font-size:0.65rem;">
                            ${isSesuai ? '✓ BISA DITANAM' : '✕ TIDAK PAS'}
                        </span>
                    </div>`;
                }

                html += `
                <div class="crop-card ${cardStyle}">
                    <span class="crop-icon">${c.icon}</span>
                    <span class="crop-name">${c.name}</span>
                    ${bottomHtml}
                </div>`;

                // ========== TABEL ANALISIS DETAIL ==========
                let tableRowHtml = `
                <tr>
                    <td class="fw-bold align-middle text-center bg-light">${c.icon}<br>${c.name}</td>
                    <td class="text-center text-muted align-middle" style="font-size:0.7rem;">
                        <div class="mb-1">💧 <b>CH (mm):</b> ${c.minH}–${c.maxH}</div>
                        <div class="mb-1">🌡️ <b>T (°C):</b> ${c.minT}–${c.maxT}</div>
                        <div class="mb-1">☁️ <b>RH (%):</b> ${c.minRH}–${c.maxRH}</div>

                        <div style="font-size:0.6rem; color:#64748b; margin-top:3px;">
                            📋 ${c.info}
                        </div>
                    </td>`;

                if (isComparing) {
                    tableRowHtml += `
                    <td class="align-middle text-center">
                        <span class="badge ${isSesuai ? 'bg-success' : 'bg-danger'} px-3 py-1 mb-1" style="font-size:0.7rem;">
                            ${isSesuai ? '✓ BISA DITANAM' : '✕ TIDAK BISA'}
                        </span>
                        <div style="font-size:0.65rem;" class="mt-1">
                            <span class="${isHujanOk ? 'text-success' : 'text-danger fw-bold'}">💧 ${vHujan.toFixed(0)} mm</span> |
                            <span class="${isSuhuOk ? 'text-success' : 'text-danger fw-bold'}">🌡️ ${vSuhu.toFixed(1)}°C</span>
                        </div>
                        ${!isSesuai
                            ? `<div class="text-danger mt-1" style="font-size:0.6rem;">${errorMsg.join('<br>')}</div>`
                            : `<div class="text-success mt-1" style="font-size:0.6rem;">${c.rec_ok}</div>`}
                    </td>`;

                    tableRowHtml += `
                    <td class="align-middle text-center" style="background-color:#fff9f9;">
                        <span class="badge ${isSesuaiCmp ? 'bg-success' : 'bg-danger'} px-3 py-1 mb-1" style="font-size:0.7rem;">
                            ${isSesuaiCmp ? '✓ BISA DITANAM' : '✕ TIDAK BISA'}
                        </span>
                        <div style="font-size:0.65rem;" class="mt-1">
                            <span class="${isHujanOkCmp ? 'text-success' : 'text-danger fw-bold'}">💧 ${vHujanCmp.toFixed(0)} mm</span> |
                            <span class="${isSuhuOkCmp ? 'text-success' : 'text-danger fw-bold'}">🌡️ ${vSuhuCmp.toFixed(1)}°C</span>
                        </div>
                        ${!isSesuaiCmp
                            ? `<div class="text-danger mt-1" style="font-size:0.6rem;">${errorMsgCmp.join('<br>')}</div>`
                            : `<div class="text-success mt-1" style="font-size:0.6rem;">${c.rec_ok}</div>`}
                    </td>`;
                } else {
                    tableRowHtml += `
                    <td class="text-center align-middle">
                        <span class="badge ${isSesuai ? 'bg-success' : 'bg-danger'} p-2 w-75 mb-1" style="font-size:0.7rem;">
                            ${isSesuai ? '✓ PAS DITANAM' : '✕ TIDAK PAS'}
                        </span>
                        <div style="font-size:0.65rem;" class="mt-1">
                            <span class="${isHujanOk ? 'text-success' : 'text-danger fw-bold'}">💧 ${vHujan.toFixed(0)} mm</span> |
                            <span class="${isSuhuOk ? 'text-success' : 'text-danger fw-bold'}">🌡️ ${vSuhu.toFixed(1)}°C</span>
                        </div>
                    </td>
                    <td class="small text-dark align-middle">
                        <div class="mb-1 pb-1">
                            <b>Keterangan Evaluasi:</b><br>
                            ${isSesuai ? c.rec_ok : `<span class="text-danger fw-bold">Tidak cocok: ${errorMsg.join(', ')}</span>`}
                        </div>
                    </td>`;
                }

                tableRowHtml += `</tr>`;
                tableHtml += tableRowHtml;
            });

            list.innerHTML = html;
            thresholdBody.innerHTML = tableHtml;
            calendarList.innerHTML = calendarHtml;

            // Also update warning cards when bulan changes
            updateWarningCards();

        } catch (error) {
            console.error("Error saat memuat data:", error);
            document.getElementById('thresholdTableBody').innerHTML = `<tr><td colspan="4" class="text-center py-4 text-danger fw-bold">Terjadi kesalahan saat memuat data. Silakan klik PROSES kembali.</td></tr>`;
        }
    }

    // ============================================================
    //  12. INIT — Jalankan saat halaman pertama kali dibuka
    // ============================================================
    window.addEventListener('DOMContentLoaded', () => {
        // Update badges
        updateBadges();

        // Update parameter summary panel
        updateParamSummary();

        // Set tab aktif & update stats/charts
        switchParameter(activeParam);

        // Set bulan saat ini & update rekomendasi + warning cards
        if (document.getElementById('pilihBulan')) {
            document.getElementById('pilihBulan').value = new Date().getMonth();
            updateRekomendasi();
        }

        // Initial warning cards
        updateWarningCards();
    });
</script>
</body>
</html>

<?php
@php

$current = $hasilCuaca['current'] ?? [];
$daily = $hasilCuaca['daily'] ?? [];

// Pemetaan kode cuaca WMO
$kodeCuaca = (int) ($current['weather_code'] ?? -1);

$deskripsiCuaca = match (true) {
$kodeCuaca === 0 => 'Cerah',
in_array($kodeCuaca, [1, 2, 3]) => 'Berawan',
in_array($kodeCuaca, [45, 48]) => 'Berkabut',
$kodeCuaca >= 51 && $kodeCuaca <= 67=> 'Gerimis / Hujan',
    $kodeCuaca >= 71 && $kodeCuaca <= 77=> 'Salju',
        $kodeCuaca >= 80 && $kodeCuaca <= 82=> 'Hujan',
            in_array($kodeCuaca, [85, 86]) => 'Hujan Salju',
            $kodeCuaca >= 95 => 'Badai Petir',
            default => 'Tidak diketahui',
            };

            $ikonCuaca = match (true) {
            $kodeCuaca === 0 => '☀️',
            in_array($kodeCuaca, [1, 2]) => '🌤️',
            $kodeCuaca === 3 => '☁️',
            in_array($kodeCuaca, [45, 48]) => '🌫️',
            ($kodeCuaca >= 51 && $kodeCuaca <= 67) ||
                ($kodeCuaca>= 80 && $kodeCuaca <= 82)=> '🌧️',
                    $kodeCuaca >= 71 && $kodeCuaca <= 77=> '❄️',
                        in_array($kodeCuaca, [85, 86]) => '🌨️',
                        $kodeCuaca >= 95 => '⛈️',
                        default => '☁️',
                        };

                        $hariIndonesia = [
                        'Minggu', 'Senin', 'Selasa', 'Rabu',
                        'Kamis', 'Jumat', 'Sabtu'
                        ];

                        $tanggalHarian = $daily['time'] ?? [];
                        $labelsGrafik = [];
                        $suhuMaksimum = [];
                        $suhuMinimum = [];
                        $peluangHujanGrafik = [];

                        foreach ($tanggalHarian as $i => $tanggal) {
                        $timestamp = strtotime($tanggal);

                        $labelsGrafik[] = $hariIndonesia[
                        (int) date('w', $timestamp)
                        ];

                        $suhuMaksimum[] =
                        $daily['temperature_2m_max'][$i] ?? null;

                        $suhuMinimum[] =
                        $daily['temperature_2m_min'][$i] ?? null;

                        $peluangHujanGrafik[] =
                        $daily['precipitation_probability_max'][$i] ?? null;
                        }
                        @endphp
                        <?

                        <!DOCTYPE html>
                        <html lang="id">

                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">

                            <title>Prediksi Cuaca | CuacaPintar</title>

                            <link rel="preconnect" href="https://fonts.googleapis.com">
                            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

                            <style>
                                * {
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                }

                                body {
                                    font-family: 'Inter', sans-serif;
                                    background: #f1f5f9;
                                    color: #18334d;
                                }

                                /* SIDEBAR */

                                .sidebar {
                                    position: fixed;
                                    inset: 0 auto 0 0;
                                    width: 260px;
                                    height: 100vh;
                                    display: flex;
                                    flex-direction: column;
                                    background: #102b46;
                                    color: white;
                                    padding: 27px 19px;
                                    overflow-y: auto;
                                    z-index: 100;
                                }

                                .brand {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    margin-bottom: 38px;
                                    text-decoration: none;
                                    color: white;
                                }

                                .brand-icon {
                                    width: 43px;
                                    height: 43px;
                                    display: grid;
                                    place-items: center;
                                    background: #183e5d;
                                    border-radius: 12px;
                                    font-size: 23px;
                                }

                                .brand h2 {
                                    font-size: 19px;
                                    font-weight: 800;
                                }

                                .brand h2 span {
                                    color: #38bdf8;
                                }

                                .brand p {
                                    margin-top: 4px;
                                    font-size: 10px;
                                    color: #aac2d6;
                                }

                                .menu-title {
                                    margin: 0 0 12px 10px;
                                    color: #8da8bf;
                                    font-size: 10px;
                                    font-weight: 700;
                                    letter-spacing: 1.3px;
                                }

                                .user-menu {
                                    display: grid;
                                    gap: 7px;
                                }

                                .user-menu a,
                                .menu-disabled {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    min-height: 45px;
                                    padding: 11px 12px;
                                    border-radius: 9px;
                                    color: #dbeafe;
                                    text-decoration: none;
                                    font-size: 13px;
                                    transition: .2s;
                                }

                                .user-menu a:hover {
                                    background: #183e5d;
                                }

                                .user-menu a.active {
                                    color: white;
                                    background: #087eb8;
                                    font-weight: 700;
                                }

                                .user-menu a span,
                                .menu-disabled span {
                                    width: 21px;
                                    text-align: center;
                                    font-size: 16px;
                                }

                                .menu-disabled {
                                    color: #91a8bb;
                                    cursor: default;
                                }

                                .menu-disabled small {
                                    margin-left: auto;
                                    padding: 3px 6px;
                                    border-radius: 5px;
                                    background: #263f57;
                                    color: #b7c6d5;
                                    font-size: 9px;
                                }

                                .menu-section {
                                    margin-top: 30px;
                                }

                                .sidebar-info {
                                    margin-top: auto;
                                    padding: 15px 12px;
                                    border: 1px solid #29445d;
                                    border-radius: 10px;
                                }

                                .sidebar-info strong {
                                    font-size: 12px;
                                    color: #7dd3fc;
                                }

                                .sidebar-info p {
                                    margin-top: 7px;
                                    color: #b6c8d8;
                                    font-size: 11px;
                                    line-height: 1.7;
                                }

                                .sidebar-logout {
                                    margin-top: 15px;
                                }

                                .sidebar-logout button {
                                    width: 100%;
                                    padding: 12px;
                                    border: 0;
                                    border-radius: 9px;
                                    background: #b93845;
                                    color: white;
                                    text-align: left;
                                    font-family: inherit;
                                    font-size: 13px;
                                    cursor: pointer;
                                }

                                .sidebar-logout button:hover {
                                    background: #dc3545;
                                }

                                .sidebar-logout button span {
                                    margin-right: 10px;
                                }

                                /* KONTEN UTAMA */

                                .main {
                                    min-height: 100vh;
                                    margin-left: 260px;
                                    padding: 30px;
                                }

                                .topbar {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    gap: 18px;
                                    padding: 19px 23px;
                                    margin-bottom: 25px;
                                    background: white;
                                    border: 1px solid #e8eef4;
                                    border-radius: 13px;
                                }

                                .breadcrumb {
                                    margin-bottom: 7px;
                                    color: #8192a5;
                                    font-size: 11px;
                                }

                                .topbar h1 {
                                    font-size: 21px;
                                }

                                .topbar p {
                                    margin-top: 5px;
                                    color: #8192a5;
                                    font-size: 12px;
                                }

                                .user-profile {
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                }

                                .avatar {
                                    width: 39px;
                                    height: 39px;
                                    display: grid;
                                    place-items: center;
                                    border-radius: 50%;
                                    background: #dff4ff;
                                    color: #087eb8;
                                    font-weight: 800;
                                }

                                .user-profile strong,
                                .user-profile small {
                                    display: block;
                                }

                                .user-profile strong {
                                    font-size: 12px;
                                }

                                .user-profile small {
                                    margin-top: 4px;
                                    color: #8493a3;
                                    font-size: 10px;
                                    text-transform: capitalize;
                                }

                                /* JUDUL DAN PENCARIAN */

                                .page-heading {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    gap: 15px;
                                    margin-bottom: 20px;
                                }

                                .eyebrow {
                                    color: #0284c7;
                                    font-size: 10px;
                                    font-weight: 800;
                                    letter-spacing: 1.5px;
                                }

                                .page-heading h2 {
                                    margin: 8px 0;
                                    font-size: 25px;
                                }

                                .page-heading p {
                                    color: #7b8b9e;
                                    font-size: 13px;
                                    line-height: 1.7;
                                }

                                .search-panel,
                                .panel,
                                .info-card,
                                .forecast-card {
                                    background: white;
                                    border: 1px solid #e8eef4;
                                    border-radius: 13px;
                                    box-shadow: 0 4px 15px rgba(18, 47, 72, .035);
                                }

                                .search-panel {
                                    padding: 21px;
                                    margin-bottom: 22px;
                                }

                                .search-heading {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    margin-bottom: 17px;
                                }

                                .search-icon {
                                    width: 41px;
                                    height: 41px;
                                    display: grid;
                                    place-items: center;
                                    border-radius: 11px;
                                    background: #e0f2fe;
                                    font-size: 19px;
                                }

                                .search-heading h3 {
                                    font-size: 15px;
                                }

                                .search-heading p {
                                    margin-top: 5px;
                                    color: #8192a5;
                                    font-size: 11px;
                                }

                                .search-form {
                                    display: flex;
                                    gap: 10px;
                                }

                                .search-form input {
                                    flex: 1;
                                    min-width: 0;
                                    padding: 13px 15px;
                                    border: 1px solid #d9e3ed;
                                    border-radius: 8px;
                                    outline: none;
                                    font-family: inherit;
                                    font-size: 13px;
                                }

                                .search-form input:focus {
                                    border-color: #0284c7;
                                    box-shadow: 0 0 0 3px rgba(2, 132, 199, .1);
                                }

                                .primary-button,
                                .search-form button {
                                    padding: 12px 17px;
                                    border: 0;
                                    border-radius: 8px;
                                    background: #087eb8;
                                    color: white;
                                    font-family: inherit;
                                    font-size: 12px;
                                    font-weight: 700;
                                    cursor: pointer;
                                }

                                .primary-button:hover,
                                .search-form button:hover {
                                    background: #03699c;
                                }

                                .error-message {
                                    margin-bottom: 20px;
                                    padding: 13px 16px;
                                    border: 1px solid #fecaca;
                                    border-radius: 9px;
                                    background: #fff1f2;
                                    color: #b91c1c;
                                    font-size: 12px;
                                    line-height: 1.6;
                                }

                                /* PILIHAN LOKASI */

                                .location-results {
                                    margin-bottom: 23px;
                                    padding: 20px;
                                    border-radius: 12px;
                                    background: white;
                                    border: 1px solid #e8eef4;
                                }

                                .location-results h3 {
                                    margin-bottom: 5px;
                                    font-size: 15px;
                                }

                                .location-results>p {
                                    margin-bottom: 15px;
                                    color: #8192a5;
                                    font-size: 11px;
                                }

                                .location-list {
                                    display: grid;
                                    gap: 10px;
                                }

                                .location-option {
                                    display: flex;
                                    align-items: center;
                                    justify-content: space-between;
                                    gap: 15px;
                                    padding: 14px;
                                    border: 1px solid #e2eaf1;
                                    border-radius: 9px;
                                }

                                .location-option strong {
                                    font-size: 13px;
                                }

                                .location-option p {
                                    margin-top: 5px;
                                    color: #8192a5;
                                    font-size: 11px;
                                }

                                .location-option form {
                                    flex-shrink: 0;
                                }

                                .location-option button {
                                    padding: 9px 12px;
                                    border: 0;
                                    border-radius: 7px;
                                    background: #e0f2fe;
                                    color: #0369a1;
                                    font-size: 11px;
                                    font-weight: 700;
                                    cursor: pointer;
                                }

                                /* BANNER LOKASI */

                                .location-banner {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    gap: 15px;
                                    padding: 25px;
                                    margin-bottom: 25px;
                                    border-radius: 13px;
                                    color: white;
                                    background: linear-gradient(120deg, #087eb8, #06b6d4);
                                }

                                .location-label {
                                    margin-bottom: 9px;
                                    color: #d7f4ff;
                                    font-size: 10px;
                                    font-weight: 800;
                                    letter-spacing: 1.3px;
                                }

                                .location-banner h2 {
                                    font-size: 23px;
                                }

                                .location-banner p {
                                    margin-top: 9px;
                                    color: #e0f7ff;
                                    font-size: 12px;
                                    line-height: 1.7;
                                }

                                .location-symbol {
                                    font-size: 53px;
                                }

                                .data-source {
                                    margin-bottom: 20px;
                                    padding: 12px 15px;
                                    border-radius: 8px;
                                    background: #eff8ff;
                                    color: #285c7e;
                                    font-size: 11px;
                                    line-height: 1.6;
                                }

                                /* BAGIAN KONTEN */

                                .section-heading {
                                    margin: 25px 0 14px;
                                }

                                .section-heading h2 {
                                    font-size: 17px;
                                }

                                .section-heading p {
                                    margin-top: 6px;
                                    color: #8192a5;
                                    font-size: 11px;
                                    line-height: 1.6;
                                }

                                .current-grid {
                                    display: grid;
                                    grid-template-columns: repeat(3, minmax(0, 1fr));
                                    gap: 14px;
                                }

                                .info-card {
                                    min-height: 135px;
                                    padding: 18px;
                                }

                                .info-icon {
                                    margin-bottom: 11px;
                                    font-size: 22px;
                                }

                                .info-card h3 {
                                    color: #8192a5;
                                    font-size: 11px;
                                    font-weight: 500;
                                }

                                .info-card strong {
                                    display: block;
                                    margin-top: 7px;
                                    color: #123b5b;
                                    font-size: 22px;
                                }

                                /* PRAKIRAAN HARIAN */

                                .forecast-grid {
                                    display: grid;
                                    grid-template-columns: repeat(4, minmax(0, 1fr));
                                    gap: 13px;
                                }

                                .forecast-card {
                                    padding: 17px 13px;
                                    text-align: center;
                                }

                                .forecast-card h3 {
                                    font-size: 13px;
                                }

                                .forecast-date {
                                    margin-top: 5px;
                                    color: #8192a5;
                                    font-size: 10px;
                                }

                                .forecast-icon {
                                    margin: 15px 0 10px;
                                    font-size: 32px;
                                }

                                .forecast-condition {
                                    color: #657b90;
                                    font-size: 11px;
                                }

                                .forecast-temperature {
                                    display: flex;
                                    justify-content: center;
                                    gap: 12px;
                                    margin-top: 12px;
                                }

                                .forecast-temperature span {
                                    font-size: 13px;
                                    font-weight: 700;
                                }

                                .forecast-temperature .max {
                                    color: #ea580c;
                                }

                                .forecast-temperature .min {
                                    color: #0284c7;
                                }

                                .rain-probability {
                                    margin-top: 12px;
                                    padding-top: 10px;
                                    border-top: 1px solid #edf1f5;
                                    color: #58738b;
                                    font-size: 10px;
                                }

                                /* GRAFIK */

                                .chart-grid {
                                    display: grid;
                                    grid-template-columns: repeat(2, minmax(0, 1fr));
                                    gap: 16px;
                                }

                                .chart-card {
                                    min-width: 0;
                                    padding: 20px;
                                    background: white;
                                    border: 1px solid #e8eef4;
                                    border-radius: 13px;
                                }

                                .chart-card h3 {
                                    font-size: 14px;
                                }

                                .chart-card p {
                                    margin-top: 6px;
                                    color: #8192a5;
                                    font-size: 10px;
                                }

                                .chart-container {
                                    position: relative;
                                    height: 260px;
                                    margin-top: 18px;
                                }

                                /* KOORDINAT */

                                .coordinate-card {
                                    margin-top: 22px;
                                    padding: 20px;
                                    background: white;
                                    border: 1px solid #e8eef4;
                                    border-radius: 13px;
                                }

                                .coordinate-card h3 {
                                    margin-bottom: 15px;
                                    font-size: 14px;
                                }

                                .coordinate-grid {
                                    display: grid;
                                    grid-template-columns: repeat(3, minmax(0, 1fr));
                                    gap: 12px;
                                }

                                .coordinate-item span {
                                    display: block;
                                    color: #8192a5;
                                    font-size: 10px;
                                }

                                .coordinate-item strong {
                                    display: block;
                                    margin-top: 6px;
                                    font-size: 12px;
                                }

                                /* HALAMAN AWAL */

                                .welcome {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    gap: 20px;
                                    padding: 37px;
                                    border-radius: 15px;
                                    background: linear-gradient(120deg, #087eb8, #06b6d4);
                                    color: white;
                                }

                                .welcome-label {
                                    margin-bottom: 12px;
                                    color: #d5f4ff;
                                    font-size: 10px;
                                    font-weight: 800;
                                    letter-spacing: 1.5px;
                                }

                                .welcome h2 {
                                    font-size: 28px;
                                    line-height: 1.35;
                                }

                                .welcome p {
                                    max-width: 560px;
                                    margin-top: 13px;
                                    color: #e0f7ff;
                                    font-size: 12px;
                                    line-height: 1.8;
                                }

                                .welcome-icon {
                                    font-size: 75px;
                                }

                                .welcome-links {
                                    display: flex;
                                    flex-wrap: wrap;
                                    gap: 9px;
                                    margin-top: 21px;
                                }

                                .welcome-links a {
                                    padding: 10px 13px;
                                    border: 1px solid rgba(255, 255, 255, .45);
                                    border-radius: 8px;
                                    color: white;
                                    text-decoration: none;
                                    font-size: 11px;
                                }

                                footer {
                                    display: flex;
                                    justify-content: space-between;
                                    gap: 10px;
                                    margin-top: 35px;
                                    padding: 17px 3px;
                                    border-top: 1px solid #e1e8ef;
                                    color: #8192a5;
                                    font-size: 10px;
                                }

                                /* RESPONSIVE */

                                @media (max-width: 1100px) {
                                    .current-grid {
                                        grid-template-columns: repeat(2, minmax(0, 1fr));
                                    }

                                    .forecast-grid {
                                        grid-template-columns: repeat(3, minmax(0, 1fr));
                                    }
                                }

                                @media (max-width: 760px) {
                                    .sidebar {
                                        position: relative;
                                        width: 100%;
                                        height: auto;
                                        min-height: auto;
                                    }

                                    .brand {
                                        margin-bottom: 22px;
                                    }

                                    .user-menu {
                                        grid-template-columns: repeat(2, minmax(0, 1fr));
                                    }

                                    .menu-section {
                                        margin-top: 20px;
                                    }

                                    .sidebar-info {
                                        margin-top: 20px;
                                    }

                                    .main {
                                        margin-left: 0;
                                        padding: 18px;
                                    }

                                    .topbar {
                                        align-items: flex-start;
                                    }

                                    .chart-grid {
                                        grid-template-columns: 1fr;
                                    }
                                }

                                @media (max-width: 500px) {
                                    .topbar {
                                        flex-direction: column;
                                    }

                                    .page-heading {
                                        display: block;
                                    }

                                    .search-form {
                                        flex-direction: column;
                                    }

                                    .current-grid,
                                    .forecast-grid {
                                        grid-template-columns: repeat(2, minmax(0, 1fr));
                                    }

                                    .location-option {
                                        align-items: flex-start;
                                        flex-direction: column;
                                    }

                                    .coordinate-grid {
                                        grid-template-columns: 1fr;
                                    }

                                    .welcome {
                                        padding: 25px;
                                    }

                                    .welcome h2 {
                                        font-size: 23px;
                                    }

                                    .welcome-icon {
                                        display: none;
                                    }

                                    footer {
                                        flex-direction: column;
                                    }
                                }
                            </style>
                        </head>

                        <body>

                            <div class="layout">

                                @include('layouts.partials.user-sidebar')

                                <main class="main">

                                    <!-- HEADER -->

                                    <header class="topbar">

                                        <div>
                                            <div class="breadcrumb">
                                                Dashboard / Informasi Cuaca / Prediksi Cuaca
                                            </div>

                                            <h1>Prediksi Cuaca</h1>

                                            <p>
                                                Informasi kondisi cuaca dan prakiraan atmosfer.
                                            </p>
                                        </div>

                                        <div class="user-profile">
                                            <div class="avatar">
                                                {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ auth()->user()->nama }}</strong>
                                                <small>{{ auth()->user()->role }}</small>
                                            </div>
                                        </div>

                                    </header>

                                    <!-- JUDUL HALAMAN -->

                                    <section class="page-heading">

                                        <div>
                                            <span class="eyebrow">WEATHER INFORMATION SYSTEM</span>

                                            <h2>Informasi Prediksi Cuaca</h2>

                                            <p>
                                                Cari lokasi untuk melihat kondisi cuaca saat ini,
                                                prakiraan harian, dan peluang hujan.
                                            </p>
                                        </div>

                                    </section>

                                    <!-- FORM PENCARIAN -->

                                    <section class="search-panel">

                                        <div class="search-heading">

                                            <div class="search-icon">🔍</div>

                                            <div>
                                                <h3>Cari Informasi Cuaca</h3>
                                                <p>
                                                    Masukkan nama kota untuk mencari pilihan lokasi.
                                                </p>
                                            </div>

                                        </div>

                                        <form method="GET"
                                            action="{{ route('cuaca.prediksi') }}"
                                            class="search-form">

                                            <input
                                                type="text"
                                                name="kota"
                                                placeholder="Contoh: Palu, Makassar, Jakarta..."
                                                value="{{ $namaKota }}"
                                                minlength="2"
                                                maxlength="100"
                                                required>

                                            <button type="submit">
                                                🔍 Cari Cuaca
                                            </button>

                                        </form>

                                    </section>

                                    <!-- PESAN ERROR -->

                                    @if ($pesanError)
                                    <div class="error-message">
                                        ⚠️ {{ $pesanError }}
                                    </div>
                                    @endif

                                    @if ($errors->any())
                                    <div class="error-message">
                                        ⚠️ {{ $errors->first() }}
                                    </div>
                                    @endif

                                    <!-- HASIL PENCARIAN LOKASI -->

                                    @if (!empty($daftarKota))

                                    <section class="location-results">

                                        <h3>Pilih Lokasi</h3>

                                        <p>
                                            Ditemukan {{ count($daftarKota) }} pilihan lokasi.
                                            Silakan pilih lokasi yang sesuai.
                                        </p>

                                        <div class="location-list">

                                            @foreach ($daftarKota as $lokasi)

                                            <article class="location-option">

                                                <div>
                                                    <strong>
                                                        {{ $lokasi['name'] ?? 'Lokasi tidak diketahui' }}
                                                    </strong>

                                                    <p>
                                                        {{ $lokasi['admin1'] ?? 'Wilayah tidak tersedia' }},
                                                        {{ $lokasi['country'] ?? 'Negara tidak tersedia' }}
                                                    </p>

                                                    <p>
                                                        Koordinat:
                                                        {{ $lokasi['latitude'] ?? '-' }},
                                                        {{ $lokasi['longitude'] ?? '-' }}
                                                    </p>
                                                </div>

                                                <form method="POST"
                                                    action="{{ route('cuaca.pilih-lokasi') }}">

                                                    @csrf

                                                    <input type="hidden"
                                                        name="nama_kota"
                                                        value="{{ $namaKota }}">

                                                    <input type="hidden"
                                                        name="nama_lokasi"
                                                        value="{{ $lokasi['name'] ?? '' }}">

                                                    <input type="hidden"
                                                        name="wilayah"
                                                        value="{{ $lokasi['admin1'] ?? '' }}">

                                                    <input type="hidden"
                                                        name="negara"
                                                        value="{{ $lokasi['country'] ?? '' }}">

                                                    <input type="hidden"
                                                        name="latitude"
                                                        value="{{ $lokasi['latitude'] ?? '' }}">

                                                    <input type="hidden"
                                                        name="longitude"
                                                        value="{{ $lokasi['longitude'] ?? '' }}">

                                                    <button type="submit">
                                                        Pilih Lokasi →
                                                    </button>

                                                </form>

                                            </article>

                                            @endforeach

                                        </div>

                                    </section>

                                    @endif

                                    <!-- HASIL CUACA -->

                                    @if ($hasilKota && $hasilCuaca)

                                    <section class="location-banner">

                                        <div>
                                            <div class="location-label">
                                                HASIL PENCARIAN LOKASI
                                            </div>

                                            <h2>
                                                📍 {{ $hasilKota['name'] }},
                                                {{ $hasilKota['country'] ?? '' }}
                                            </h2>

                                            <p>
                                                Informasi kondisi cuaca dan prakiraan
                                                untuk lokasi yang kamu pilih.
                                            </p>
                                        </div>

                                        <div class="location-symbol">
                                            {{ $ikonCuaca }}
                                        </div>

                                    </section>

                                    <div class="data-source">
                                        ℹ️ Sumber data cuaca: Open-Meteo.
                                        Prakiraan merupakan hasil model cuaca dan dapat berbeda
                                        dari kondisi aktual di lokasi.
                                        Zona waktu: {{ $hasilCuaca['timezone'] ?? 'Mengikuti lokasi' }}.
                                    </div>

                                    <!-- CUACA SAAT INI -->

                                    <div class="section-heading">
                                        <h2>Informasi Cuaca Saat Ini</h2>
                                        <p>
                                            Data kondisi cuaca terkini dari layanan Open-Meteo.
                                            Waktu data: {{ $current['time'] ?? '-' }}.
                                        </p>
                                    </div>

                                    <section class="current-grid">

                                        <article class="info-card">
                                            <div class="info-icon">🌡️</div>
                                            <h3>Suhu Udara</h3>
                                            <strong>
                                                {{ $current['temperature_2m'] ?? '-' }}°C
                                            </strong>
                                        </article>

                                        <article class="info-card">
                                            <div class="info-icon">💧</div>
                                            <h3>Kelembapan Udara</h3>
                                            <strong>
                                                {{ $current['relative_humidity_2m'] ?? '-' }}%
                                            </strong>
                                        </article>

                                        <article class="info-card">
                                            <div class="info-icon">🌬️</div>
                                            <h3>Kecepatan Angin</h3>
                                            <strong>
                                                {{ $current['wind_speed_10m'] ?? '-' }} km/jam
                                            </strong>
                                        </article>

                                        <article class="info-card">
                                            <div class="info-icon">🌡️</div>
                                            <h3>Suhu Terasa</h3>
                                            <strong>
                                                {{ $current['apparent_temperature'] ?? '-' }}°C
                                            </strong>
                                        </article>

                                        <article class="info-card">
                                            <div class="info-icon">🌧️</div>
                                            <h3>Curah Hujan</h3>
                                            <strong>
                                                {{ $current['precipitation'] ?? '-' }} mm
                                            </strong>
                                        </article>

                                        <article class="info-card">
                                            <div class="info-icon">☁️</div>
                                            <h3>Kondisi Cuaca</h3>
                                            <strong>{{ $deskripsiCuaca }}</strong>
                                        </article>

                                    </section>

                                    <!-- PRAKIRAAN HARIAN -->

                                    <div class="section-heading">
                                        <h2>Prakiraan Cuaca Harian</h2>
                                        <p>
                                            Perkiraan suhu maksimum, minimum, dan peluang hujan
                                            selama tujuh hari.
                                        </p>
                                    </div>

                                    <section class="forecast-grid">

                                        @forelse ($tanggalHarian as $i => $tanggal)

                                        @php
                                        $kodeHarian = (int) ($daily['weather_code'][$i] ?? -1);

                                        $infoHarian = match (true) {
                                        $kodeHarian === 0 => ['Cerah', '☀️'],
                                        in_array($kodeHarian, [1, 2]) => ['Cerah Berawan', '🌤️'],
                                        $kodeHarian === 3 => ['Berawan', '☁️'],
                                        in_array($kodeHarian, [45, 48]) => ['Berkabut', '🌫️'],
                                        $kodeHarian >= 51 && $kodeHarian <= 67=> ['Gerimis / Hujan', '🌧️'],
                                            $kodeHarian >= 71 && $kodeHarian <= 77=> ['Salju', '❄️'],
                                                $kodeHarian >= 80 && $kodeHarian <= 82=> ['Hujan', '🌧️'],
                                                    in_array($kodeHarian, [85, 86]) => ['Hujan Salju', '🌨️'],
                                                    $kodeHarian >= 95 => ['Badai Petir', '⛈️'],
                                                    default => ['Tidak diketahui', '☁️'],
                                                    };

                                                    $timestampHarian = strtotime($tanggal);
                                                    $namaHari = $hariIndonesia[
                                                    (int) date('w', $timestampHarian)
                                                    ];
                                                    @endphp

                                                    <article class="forecast-card">

                                                        <h3>{{ $namaHari }}</h3>

                                                        <div class="forecast-date">
                                                            {{ date('d/m/Y', $timestampHarian) }}
                                                        </div>

                                                        <div class="forecast-icon">
                                                            {{ $infoHarian[1] }}
                                                        </div>

                                                        <p class="forecast-condition">
                                                            {{ $infoHarian[0] }}
                                                        </p>

                                                        <div class="forecast-temperature">
                                                            <span class="max">
                                                                {{ $daily['temperature_2m_max'][$i] ?? '-' }}°C
                                                            </span>

                                                            <span class="min">
                                                                {{ $daily['temperature_2m_min'][$i] ?? '-' }}°C
                                                            </span>
                                                        </div>

                                                        <p class="rain-probability">
                                                            💧 Peluang hujan:
                                                            {{ $daily['precipitation_probability_max'][$i] ?? '-' }}%
                                                        </p>

                                                    </article>

                                                    @empty

                                                    <p>Data prakiraan harian tidak tersedia.</p>

                                                    @endforelse

                                    </section>

                                    <!-- GRAFIK CUACA -->

                                    @if (!empty($labelsGrafik))

                                    <div class="section-heading">
                                        <h2>Grafik Perkiraan Cuaca</h2>
                                        <p>
                                            Perbandingan suhu maksimum, minimum,
                                            dan peluang hujan.
                                        </p>
                                    </div>

                                    <section class="chart-grid">

                                        <article class="chart-card">
                                            <h3>Grafik Perubahan Suhu</h3>
                                            <p>Satuan suhu dalam derajat Celsius.</p>

                                            <div class="chart-container">
                                                <canvas id="grafikSuhu"></canvas>
                                            </div>
                                        </article>

                                        <article class="chart-card">
                                            <h3>Grafik Peluang Hujan</h3>
                                            <p>Persentase kemungkinan terjadinya hujan.</p>

                                            <div class="chart-container">
                                                <canvas id="grafikHujan"></canvas>
                                            </div>
                                        </article>

                                    </section>

                                    @endif

                                    <!-- INFORMASI KOORDINAT -->

                                    <section class="coordinate-card">

                                        <h3>📍 Informasi Lokasi</h3>

                                        <div class="coordinate-grid">

                                            <div class="coordinate-item">
                                                <span>Nama Kota</span>
                                                <strong>{{ $hasilKota['name'] }}</strong>
                                            </div>

                                            <div class="coordinate-item">
                                                <span>Latitude</span>
                                                <strong>{{ $hasilKota['latitude'] }}</strong>
                                            </div>

                                            <div class="coordinate-item">
                                                <span>Longitude</span>
                                                <strong>{{ $hasilKota['longitude'] }}</strong>
                                            </div>

                                        </div>

                                    </section>

                                    @elseif (empty($daftarKota))

                                    <!-- HALAMAN AWAL -->

                                    <section class="welcome">

                                        <div>
                                            <div class="welcome-label">
                                                WELCOME TO CUACAPINTAR
                                            </div>

                                            <h2>
                                                Pantau Cuaca,<br>
                                                Rencanakan Aktivitasmu!
                                            </h2>

                                            <p>
                                                Dapatkan informasi prakiraan cuaca dan informasi
                                                pendukung kondisi laut untuk membantu aktivitas
                                                sehari-hari maupun kegiatan masyarakat pesisir.
                                            </p>

                                            <div class="welcome-links">
                                                <a href="{{ route('cuaca.prediksi') }}">
                                                    🌤️ Cari Informasi Cuaca
                                                </a>
                                            </div>
                                        </div>

                                        <div class="welcome-icon">🌤️</div>

                                    </section>

                                    <div class="section-heading">
                                        <h2>Mulai Periksa Cuaca</h2>
                                        <p>
                                            Gunakan kolom pencarian di atas untuk mendapatkan
                                            informasi cuaca suatu kota.
                                        </p>
                                    </div>

                                    @endif

                                    <footer>
                                        <span>© {{ date('Y') }} CuacaPintar</span>
                                        <span>Sistem Informasi Cuaca dan Kelautan</span>
                                    </footer>

                                </main>

                            </div>

                            @if ($hasilKota && $hasilCuaca && !empty($labelsGrafik))

                            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

                            <script>
                                const labelCuaca = {
                                    {
                                        \
                                        Illuminate\ Support\ Js::from($labelsGrafik)
                                    }
                                };
                                const dataSuhuMax = {
                                    {
                                        \
                                        Illuminate\ Support\ Js::from($suhuMaksimum)
                                    }
                                };
                                const dataSuhuMin = {
                                    {
                                        \
                                        Illuminate\ Support\ Js::from($suhuMinimum)
                                    }
                                };
                                const dataPeluangHujan = {
                                    {
                                        \
                                        Illuminate\ Support\ Js::from($peluangHujanGrafik)
                                    }
                                };

                                if (typeof Chart !== 'undefined') {

                                    const canvasSuhu = document.getElementById('grafikSuhu');

                                    if (canvasSuhu) {
                                        new Chart(canvasSuhu, {
                                            type: 'line',
                                            data: {
                                                labels: labelCuaca,
                                                datasets: [{
                                                        label: 'Suhu Maksimum',
                                                        data: dataSuhuMax,
                                                        borderColor: '#f97316',
                                                        backgroundColor: 'rgba(249, 115, 22, 0.10)',
                                                        borderWidth: 3,
                                                        tension: 0.4,
                                                        fill: true
                                                    },
                                                    {
                                                        label: 'Suhu Minimum',
                                                        data: dataSuhuMin,
                                                        borderColor: '#0284c7',
                                                        backgroundColor: 'rgba(2, 132, 199, 0.08)',
                                                        borderWidth: 3,
                                                        tension: 0.4,
                                                        fill: true
                                                    }
                                                ]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: {
                                                        position: 'bottom'
                                                    }
                                                },
                                                scales: {
                                                    y: {
                                                        title: {
                                                            display: true,
                                                            text: 'Suhu (°C)'
                                                        }
                                                    }
                                                }
                                            }
                                        });
                                    }

                                    const canvasHujan = document.getElementById('grafikHujan');

                                    if (canvasHujan) {
                                        new Chart(canvasHujan, {
                                            type: 'bar',
                                            data: {
                                                labels: labelCuaca,
                                                datasets: [{
                                                    label: 'Peluang Hujan',
                                                    data: dataPeluangHujan,
                                                    backgroundColor: '#0ea5e9',
                                                    borderRadius: 7,
                                                    borderSkipped: false
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: {
                                                        display: false
                                                    }
                                                },
                                                scales: {
                                                    y: {
                                                        beginAtZero: true,
                                                        max: 100,
                                                        title: {
                                                            display: true,
                                                            text: 'Peluang Hujan (%)'
                                                        }
                                                    }
                                                }
                                            }
                                        });
                                    }

                                } else {
                                    console.error('Chart.js tidak berhasil dimuat.');
                                }
                            </script>

                            @endif

                        </body>

                        </html>
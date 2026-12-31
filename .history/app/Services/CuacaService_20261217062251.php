
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class CuacaService
{
    // ==========================================
    // KONFIGURASI LAYANAN API
    // ==========================================

    private const URL_GEOCODING =
        'https://geocoding-api.open-meteo.com/v1/search';

    private const URL_FORECAST =
        'https://api.open-meteo.com/v1/forecast';

    private const URL_MARINE =
        'https://marine-api.open-meteo.com/v1/marine';

    private const USER_AGENT = 'CuacaPintar-Laravel/1.0';

    // ==========================================
    // 1. MENGAMBIL DATA DARI API
    // ==========================================

    private function ambilData(
        string $url,
        array $parameter
    ): array {

        try {

            $response = Http::acceptJson()
                ->withUserAgent(self::USER_AGENT)
                ->timeout(25)
                ->connectTimeout(10)
                ->get($url, $parameter);

        } catch (Throwable $e) {

            throw new RuntimeException(
                'Gagal menghubungi layanan cuaca. Periksa koneksi internet.',
                0,
                $e
            );
        }

        $data = $response->json();

        // --------------------------------------
        // MEMERIKSA STATUS HTTP
        // --------------------------------------

        if (!$response->successful()) {

            $pesanAPI = '';

            if (is_array($data)) {
                $pesanAPI = $data['reason']
                    ?? $data['message']
                    ?? '';
            }

            throw new RuntimeException(
                'Layanan cuaca mengembalikan HTTP ' .
                $response->status() .
                ($pesanAPI !== '' ? ': ' . $pesanAPI : '.')
            );
        }

        // --------------------------------------
        // MEMERIKSA FORMAT JSON
        // --------------------------------------

        if (
            !is_array($data) ||
            empty($data)
        ) {
            throw new RuntimeException(
                'Data yang diterima dari API tidak valid.'
            );
        }

        // --------------------------------------
        // MEMERIKSA PESAN ERROR DARI API
        // --------------------------------------

        if (($data['error'] ?? false) === true) {

            throw new RuntimeException(
                $data['reason']
                    ?? 'Permintaan data cuaca tidak dapat diproses.'
            );
        }

        return $data;
    }

    // ==========================================
    // 2. VALIDASI KOORDINAT
    // ==========================================

    private function validasiKoordinat(
        mixed $latitude,
        mixed $longitude
    ): array {

        if (
            !is_numeric($latitude) ||
            !is_numeric($longitude)
        ) {
            throw new InvalidArgumentException(
                'Koordinat harus berupa angka.'
            );
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        if (
            !is_finite($latitude) ||
            !is_finite($longitude) ||
            $latitude < -90 ||
            $latitude > 90 ||
            $longitude < -180 ||
            $longitude > 180
        ) {
            throw new InvalidArgumentException(
                'Koordinat lokasi tidak valid.'
            );
        }

        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    // ==========================================
    // 3. MENCARI BEBERAPA PILIHAN KOTA
    // ==========================================

    public function cariBeberapaKota(
        string $namaKota,
        ?string $kodeNegara = null
    ): array {

        $namaKota = trim($namaKota);

        if ($namaKota === '') {
            throw new InvalidArgumentException(
                'Nama kota tidak boleh kosong.'
            );
        }

        if (mb_strlen($namaKota) < 2) {
            throw new InvalidArgumentException(
                'Masukkan minimal 2 karakter nama lokasi.'
            );
        }

        $parameter = [
            'name' => $namaKota,
            'count' => 10,
            'language' => 'id',
            'format' => 'json',
        ];

        // Opsional: membatasi pencarian negara.
        // Contoh Indonesia menggunakan ID.

        if ($kodeNegara !== null) {

            $kodeNegara = strtoupper(
                trim($kodeNegara)
            );

            if (!preg_match('/^[A-Z]{2}$/', $kodeNegara)) {
                throw new InvalidArgumentException(
                    'Kode negara tidak valid.'
                );
            }

            $parameter['countryCode'] = $kodeNegara;
        }

        $data = $this->ambilData(
            self::URL_GEOCODING,
            $parameter
        );

        if (
            !isset($data['results']) ||
            !is_array($data['results'])
        ) {
            return [];
        }

        return array_values($data['results']);
    }

    // ==========================================
    // 4. MENCARI SATU KOTA
    // ==========================================

    public function cariKota(string $namaKota): ?array
    {
        $hasil = $this->cariBeberapaKota($namaKota);

        return $hasil[0] ?? null;
    }

    // ==========================================
    // 5. PRAKIRAAN CUACA DARAT
    // ==========================================

    public function prakiraanCuaca(
        mixed $latitude,
        mixed $longitude
    ): array {

        $koordinat = $this->validasiKoordinat(
            $latitude,
            $longitude
        );

        $parameter = [

            'latitude' => $koordinat['latitude'],
            'longitude' => $koordinat['longitude'],

            // Kondisi cuaca saat ini
            'current' => implode(',', [
                'temperature_2m',
                'relative_humidity_2m',
                'apparent_temperature',
                'is_day',
                'precipitation',
                'rain',
                'showers',
                'weather_code',
                'cloud_cover',
                'pressure_msl',
                'surface_pressure',
                'wind_speed_10m',
                'wind_direction_10m',
                'wind_gusts_10m',
            ]),

            // Prakiraan per jam
            'hourly' => implode(',', [
                'temperature_2m',
                'relative_humidity_2m',
                'dew_point_2m',
                'apparent_temperature',
                'precipitation_probability',
                'precipitation',
                'rain',
                'showers',
                'weather_code',
                'cloud_cover',
                'pressure_msl',
                'visibility',
                'wind_speed_10m',
                'wind_direction_10m',
                'wind_gusts_10m',
            ]),

            // Prakiraan harian
            'daily' => implode(',', [
                'weather_code',
                'temperature_2m_max',
                'temperature_2m_min',
                'apparent_temperature_max',
                'apparent_temperature_min',
                'sunrise',
                'sunset',
                'daylight_duration',
                'sunshine_duration',
                'precipitation_sum',
                'rain_sum',
                'showers_sum',
                'precipitation_hours',
                'precipitation_probability_max',
                'wind_speed_10m_max',
                'wind_gusts_10m_max',
                'wind_direction_10m_dominant',
            ]),

            'temperature_unit' => 'celsius',
            'wind_speed_unit' => 'kmh',
            'precipitation_unit' => 'mm',

            // Mengikuti zona waktu lokasi.
            'timezone' => 'auto',

            'forecast_days' => 7,
        ];

        $data = $this->ambilData(
            self::URL_FORECAST,
            $parameter
        );

        // Memastikan data utama tersedia.
        if (
            empty($data['current']) ||
            empty($data['hourly']) ||
            empty($data['daily'])
        ) {
            throw new RuntimeException(
                'Data prakiraan cuaca belum lengkap.'
            );
        }

        return $data;
    }

    // ==========================================
    // 6. PRAKIRAAN GELOMBANG LAUT
    // ==========================================

    public function prakiraanLaut(
        mixed $latitude,
        mixed $longitude
    ): array {

        $koordinat = $this->validasiKoordinat(
            $latitude,
            $longitude
        );

        $parameter = [

            'latitude' => $koordinat['latitude'],
            'longitude' => $koordinat['longitude'],

            // Kondisi gelombang saat ini.
            'current' => implode(',', [
                'wave_height',
                'wave_direction',
                'wave_period',
                'wind_wave_height',
                'wind_wave_direction',
                'wind_wave_period',
                'swell_wave_height',
                'swell_wave_direction',
                'swell_wave_period',
            ]),

            // Prakiraan gelombang per jam.
            'hourly' => implode(',', [
                'wave_height',
                'wave_direction',
                'wave_period',
                'wind_wave_height',
                'wind_wave_direction',
                'wind_wave_period',
                'swell_wave_height',
                'swell_wave_direction',
                'swell_wave_period',
            ]),

            // Ringkasan gelombang harian.
            'daily' => implode(',', [
                'wave_height_max',
                'wave_height_min',
                'wave_period_max',
                'wave_period_min',
                'wind_wave_height_max',
                'wind_wave_height_min',
                'swell_wave_height_max',
                'swell_wave_height_min',
            ]),

            'timezone' => 'auto',
            'forecast_days' => 7,
        ];

        $data = $this->ambilData(
            self::URL_MARINE,
            $parameter
        );

        if (
            empty($data['hourly']) ||
            empty($data['daily'])
        ) {
            throw new RuntimeException(
                'Data prakiraan gelombang laut belum lengkap.'
            );
        }

        return $data;
    }
}

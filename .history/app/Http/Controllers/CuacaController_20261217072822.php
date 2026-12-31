<?php

namespace App\Http\Controllers;

use App\Services\CuacaService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CuacaController extends Controller
{
    protected CuacaService $cuacaService;

    public function __construct(CuacaService $cuacaService)
    {
        $this->cuacaService = $cuacaService;
    }

    // ==========================================
    // 1. MENAMPILKAN HALAMAN PREDIKSI CUACA
    // ==========================================

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'kota' => ['nullable', 'string', 'min:2', 'max:100'],
        ]);

        $namaKota = trim($validated['kota'] ?? '');

        $daftarKota = [];
        $hasilKota = null;
        $hasilCuaca = null;
        $pesanError = null;

        // --------------------------------------
        // PENCARIAN KOTA
        // --------------------------------------

        if ($namaKota !== '') {

            try {

                $daftarKota = $this->cuacaService
                    ->cariBeberapaKota($namaKota);

                if (empty($daftarKota)) {
                    $pesanError = 'Lokasi tidak ditemukan. Periksa kembali nama kota.';
                }
            } catch (Throwable $e) {

                Log::error('Pencarian lokasi CuacaPintar gagal.', [
                    'message' => $e->getMessage(),
                ]);

                $pesanError = 'Pencarian lokasi gagal. Periksa koneksi internet dan coba kembali.';
            }
        }

        return view('cuaca.prediksi', [
            'namaKota' => $namaKota,
            'daftarKota' => $daftarKota,
            'hasilKota' => $hasilKota,
            'hasilCuaca' => $hasilCuaca,
            'pesanError' => $pesanError,
        ]);
    }

    // ==========================================
    // 2. MEMILIH LOKASI DAN MENGAMBIL CUACA
    // ==========================================

    public function pilihLokasi(Request $request): View|RedirectResponse
    {
        Log::info('DEBUG CuacaPintar: pilihLokasi dipanggil.', [
            'user_id' => $request->user()?->getAuthIdentifier(),
            'ip_address' => $request->ip(),
        ]);


        // --------------------------------------
        // VALIDASI LOKASI
        // --------------------------------------

        $validated = $request->validate(
            [
                'nama_kota' => ['nullable', 'string', 'max:100'],
                'nama_lokasi' => ['required', 'string', 'max:150'],
                'wilayah' => ['nullable', 'string', 'max:150'],
                'negara' => ['nullable', 'string', 'max:100'],
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
            ],
            [
                'nama_lokasi.required' => 'Lokasi belum dipilih.',
                'latitude.required' => 'Koordinat latitude tidak tersedia.',
                'longitude.required' => 'Koordinat longitude tidak tersedia.',
                'latitude.between' => 'Latitude tidak valid.',
                'longitude.between' => 'Longitude tidak valid.',
            ]
        );

        // --------------------------------------
        // MENYIAPKAN INFORMASI LOKASI
        // --------------------------------------

        $hasilKota = [
            'name' => trim($validated['nama_lokasi']),
            'admin1' => trim($validated['wilayah'] ?? ''),
            'country' => trim($validated['negara'] ?? ''),
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
        ];

        $namaKota = trim($validated['nama_kota'] ?? '');

        // --------------------------------------
        // MENGAMBIL DATA CUACA
        // --------------------------------------

        try {

            $hasilCuaca = $this->cuacaService->prakiraanCuaca(
                $hasilKota['latitude'],
                $hasilKota['longitude']
            );

            if (
                empty($hasilCuaca['current']) ||
                empty($hasilCuaca['daily'])
            ) {
                throw new \RuntimeException(
                    'Data cuaca belum tersedia untuk lokasi tersebut.'
                );
            }
        } catch (Throwable $e) {

            Log::error('Pengambilan data cuaca CuacaPintar gagal.', [
                'message' => $e->getMessage(),
                'latitude' => $hasilKota['latitude'],
                'longitude' => $hasilKota['longitude'],
            ]);

            return redirect()
                ->route('cuaca.prediksi')
                ->withErrors([
                    'kota' => 'Data cuaca tidak tersedia. Silakan pilih lokasi lain atau coba kembali.',
                ])
                ->withInput();
        }

        // --------------------------------------
        // MENYIMPAN RIWAYAT PENCARIAN
        // --------------------------------------

        // --------------------------------------
        // MENYIMPAN RIWAYAT PENCARIAN
        // --------------------------------------

        try {

            $userId = $request->user()->getAuthIdentifier();

            $riwayatId = DB::table('riwayat_pencarian')
                ->insertGetId([
                    'user_id' => $userId,
                    'nama_kota' => $hasilKota['name'],
                    'latitude' => $hasilKota['latitude'],
                    'longitude' => $hasilKota['longitude'],
                ]);

            Log::info('Riwayat pencarian berhasil disimpan.', [
                'riwayat_id' => $riwayatId,
                'user_id' => $userId,
                'nama_kota' => $hasilKota['name'],
            ]);
        } catch (Throwable $e) {

            Log::error('Penyimpanan riwayat CuacaPintar gagal.', [
                'user_id' => $request->user()?->getAuthIdentifier(),
                'nama_kota' => $hasilKota['name'],
                'message' => $e->getMessage(),
            ]);
        }

        // --------------------------------------
        // MENAMPILKAN HASIL CUACA
        // --------------------------------------

        return view('cuaca.prediksi', [
            'namaKota' => $namaKota,
            'daftarKota' => [],
            'hasilKota' => $hasilKota,
            'hasilCuaca' => $hasilCuaca,
            'pesanError' => null,
        ]);
    }
}

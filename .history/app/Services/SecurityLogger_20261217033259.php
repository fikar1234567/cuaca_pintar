
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SecurityLogger
{
    /**
     * Mencatat aktivitas keamanan ke database.
     *
     * userId dapat bernilai null apabila aktivitas
     * tidak berkaitan dengan akun yang ditemukan.
     */
    public static function record(
        ?int $userId,
        string $eventType,
        string $description,
        ?string $ipAddress = null,
        string $severity = 'info'
    ): void {

        // Memastikan tingkat keamanan valid.
        $daftarSeverity = [
            'info',
            'warning',
            'critical',
        ];

        if (!in_array($severity, $daftarSeverity, true)) {
            $severity = 'info';
        }

        // Memvalidasi alamat IP.
        if (
            !is_string($ipAddress) ||
            !filter_var($ipAddress, FILTER_VALIDATE_IP)
        ) {
            $ipAddress = null;
        }

        try {

            DB::table('security_logs')->insert([

                'user_id' => $userId,

                'event_type' => substr($eventType, 0, 100),

                'description' => $description,

                'ip_address' => $ipAddress,

                'severity' => $severity,

                // created_at menggunakan DEFAULT CURRENT_TIMESTAMP
                // dari database.

            ]);

        } catch (Throwable $e) {

            // Jika pencatatan database gagal,
            // simpan informasi kegagalan ke log Laravel.
            Log::error(
                'Gagal menyimpan catatan keamanan CuacaPintar.',
                [
                    'event_type' => $eventType,
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                ]
            );
        }
    }
}

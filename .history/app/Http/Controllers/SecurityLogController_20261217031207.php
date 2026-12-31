
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class SecurityLogController extends Controller
{
    /**
     * Menampilkan catatan keamanan aplikasi.
     */
    public function index(Request $request): View
    {
        // Validasi pencarian dan filter.
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'severity' => ['nullable', 'in:info,warning,critical'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $search = trim($validated['search'] ?? '');
        $severity = $validated['severity'] ?? '';
        $from = $validated['from'] ?? '';
        $to = $validated['to'] ?? '';

        // Mengambil catatan keamanan beserta identitas pengguna.
        $query = DB::table('security_logs')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'security_logs.user_id'
            )
            ->select([
                'security_logs.id',
                'security_logs.user_id',
                'users.nama as user_nama',
                'users.email as user_email',
                'security_logs.event_type',
                'security_logs.description',
                'security_logs.ip_address',
                'security_logs.severity',
                'security_logs.created_at',
            ]);

        // Pencarian aktivitas, pengguna, dan alamat IP.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where(
                    'security_logs.event_type',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'security_logs.description',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'security_logs.ip_address',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'users.nama',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'users.email',
                    'LIKE',
                    "%{$search}%"
                );
            });
        }

        // Filter tingkat keamanan.
        if ($severity !== '') {
            $query->where(
                'security_logs.severity',
                $severity
            );
        }

        // Filter tanggal awal.
        if ($from !== '') {
            $query->whereDate(
                'security_logs.created_at',
                '>=',
                $from
            );
        }

        // Filter tanggal akhir.
        if ($to !== '') {
            $query->whereDate(
                'security_logs.created_at',
                '<=',
                $to
            );
        }

        // Mengurutkan catatan terbaru.
        $logs = $query
            ->orderByDesc('security_logs.created_at')
            ->orderByDesc('security_logs.id')
            ->paginate(15)
            ->withQueryString();

        // Statistik seluruh catatan keamanan.
        $totalLogs = DB::table('security_logs')->count();

        $totalInfo = DB::table('security_logs')
            ->where('severity', 'info')
            ->count();

        $totalWarning = DB::table('security_logs')
            ->where('severity', 'warning')
            ->count();

        $totalCritical = DB::table('security_logs')
            ->where('severity', 'critical')
            ->count();

        return view('admin.security.index', compact(
            'logs',
            'search',
            'severity',
            'from',
            'to',
            'totalLogs',
            'totalInfo',
            'totalWarning',
            'totalCritical'
        ));
    }
}

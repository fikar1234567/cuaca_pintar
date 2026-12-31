
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catatan Keamanan - CuacaPintar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #18334d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #102b46;
            color: white;
            padding: 30px 22px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu-title {
            color: #91a9bc;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .menu {
            display: block;
            padding: 13px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .menu:hover,
        .menu.active {
            background: #183e5d;
        }

        .logout-button {
            width: 100%;
            padding: 13px 15px;
            border: none;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 22px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            font-size: 23px;
        }

        .admin-info {
            color: #0788ce;
            font-size: 13px;
            font-weight: bold;
        }

        .description {
            color: #8293a3;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #e5edf3;
            border-radius: 12px;
        }

        .stat-card p {
            font-size: 13px;
            color: #8293a3;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            color: #102b46;
        }

        .filter-card,
        .table-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .filter-card h3 {
            font-size: 16px;
            margin-bottom: 17px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
            gap: 10px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce6ee;
            border-radius: 8px;
            font-size: 13px;
            background: white;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #0788ce;
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-search {
            background: #087eb8;
            color: white;
        }

        .btn-reset {
            background: #e2e8f0;
            color: #18334d;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .table-heading h3 {
            font-size: 17px;
        }

        .table-heading span {
            font-size: 12px;
            color: #8293a3;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th {
            padding: 14px;
            background: #f1f6fa;
            color: #536b80;
            font-size: 12px;
            text-align: left;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 12px;
            line-height: 1.6;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .severity-info {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .severity-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .severity-critical {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8293a3;
        }

        .description-cell {
            max-width: 330px;
            overflow-wrap: anywhere;
        }

        .pagination {
            margin-top: 22px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-form {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 22px;
            }

            .main {
                padding: 18px;
            }

            .statistics,
            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            Cuaca<span>Pintar</span>
        </div>

        <div class="menu-title">
            MENU ADMINISTRATOR
        </div>

        <a href="{{ route('admin.dashboard') }}" class="menu">
            Dashboard Admin
        </a>

        <a href="{{ route('admin.users.index') }}" class="menu">
            Manajemen Pengguna
        </a>

        <a href="{{ route('admin.security.index') }}" class="menu active">
            Catatan Keamanan
        </a>

        <form action="{{ route('logout') }}"
              method="POST"
              style="margin-top: 25px;">

            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>

        </form>

    </aside>

    <main class="main">

        <header class="topbar">

            <h1>Catatan Keamanan</h1>

            <div class="admin-info">
                ADMINISTRATOR
            </div>

        </header>

        <p class="description">
            Pantau dan periksa catatan keamanan yang tersimpan
            dalam sistem CuacaPintar.
        </p>

        <section class="statistics">

            <div class="stat-card">
                <p>Total Catatan</p>
                <h2>{{ $totalLogs }}</h2>
            </div>

            <div class="stat-card">
                <p>Informasi</p>
                <h2>{{ $totalInfo }}</h2>
            </div>

            <div class="stat-card">
                <p>Peringatan</p>
                <h2>{{ $totalWarning }}</h2>
            </div>

            <div class="stat-card">
                <p>Kritis</p>
                <h2>{{ $totalCritical }}</h2>
            </div>

        </section>

        <section class="filter-card">

            <h3>Pencarian dan Filter Catatan</h3>

            <form action="{{ route('admin.security.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari aktivitas, pengguna, atau IP..."
                    maxlength="150"
                >

                <select name="severity">

                    <option value="">Semua Tingkat</option>

                    <option value="info"
                        {{ $severity === 'info' ? 'selected' : '' }}>
                        Informasi
                    </option>

                    <option value="warning"
                        {{ $severity === 'warning' ? 'selected' : '' }}>
                        Peringatan
                    </option>

                    <option value="critical"
                        {{ $severity === 'critical' ? 'selected' : '' }}>
                        Kritis
                    </option>

                </select>

                <input
                    type="date"
                    name="from"
                    value="{{ $from }}"
                    aria-label="Tanggal awal"
                >

                <input
                    type="date"
                    name="to"
                    value="{{ $to }}"
                    aria-label="Tanggal akhir"
                >

                <button type="submit" class="btn btn-search">
                    Cari
                </button>

                <a href="{{ route('admin.security.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>

            </form>

        </section>

        <section class="table-card">

            <div class="table-heading">

                <h3>Daftar Catatan Keamanan</h3>

                <span>
                    Ditemukan {{ $logs->total() }} catatan
                </span>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Jenis Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>Alamat IP</th>
                            <th>Tingkat</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($logs as $index => $log)

                            <tr>

                                <td>
                                    {{ $logs->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $log->created_at
                                        ? \Illuminate\Support\Carbon::parse($log->created_at)->format('d-m-Y H:i:s')
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($log->user_id === null)
                                        <span style="color: #94a3b8;">
                                            Akun dihapus / tidak terkait
                                        </span>
                                    @else
                                        <strong>{{ $log->user_nama ?? 'Pengguna' }}</strong>
                                        <br>
                                        <span style="color: #8293a3;">
                                            {{ $log->user_email ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $log->event_type }}
                                </td>

                                <td class="description-cell">
                                    {{ $log->description }}
                                </td>

                                <td>
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td>

                                    @if ($log->severity === 'info')
                                        <span class="badge severity-info">
                                            INFO
                                        </span>

                                    @elseif ($log->severity === 'warning')
                                        <span class="badge severity-warning">
                                            WARNING
                                        </span>

                                    @elseif ($log->severity === 'critical')
                                        <span class="badge severity-critical">
                                            CRITICAL
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada catatan keamanan yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $logs->links() }}
            </div>

        </section>

        <div class="footer">
            &copy; {{ date('Y') }} CuacaPintar.
            Administrator Panel.
        </div>

    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Pengguna - CuacaPintar</title>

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
            font-size: 12px;
            color: #91a9bc;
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
            color: white;
            background: #dc3545;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: white;
            padding: 22px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 23px;
        }

        .admin-info {
            font-size: 13px;
            font-weight: bold;
            color: #0788ce;
        }

        .description {
            color: #8293a3;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.6;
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
            border-radius: 12px;
            border: 1px solid #e5edf3;
        }

        .stat-card p {
            font-size: 13px;
            color: #8293a3;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 25px;
            color: #102b46;
        }

        .filter-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .filter-card h3 {
            margin-bottom: 17px;
            font-size: 16px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 10px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce6ee;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #0788ce;
        }

        .btn {
            border: none;
            padding: 12px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-search {
            background: #087eb8;
            color: white;
        }

        .btn-reset {
            background: #e2e8f0;
            color: #18334d;
        }

        .table-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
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
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f1f6fa;
            color: #536b80;
            font-size: 12px;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .role-admin {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .role-user {
            background: #f1f5f9;
            color: #475569;
        }

        .status-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .status-nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-terkunci {
            background: #fef3c7;
            color: #92400e;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8293a3;
        }

        .pagination {
            margin-top: 22px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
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

            <a href="{{ route('admin.users.index') }}" class="menu active">
                Manajemen Pengguna
            </a>

            <a href="{{ route('admin.security.index') }}" class="menu">
                Catatan Keamanan
            </a>

            <form action="{{ route('logout') }}" method="POST"
                style="margin-top: 25px;">

                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>

            </form>

        </aside>

        <main class="main">

            <header class="topbar">

                <h1>Manajemen Pengguna</h1>

                <div class="admin-info">
                    ADMINISTRATOR
                </div>

            </header>

            <p class="description">
                Kelola dan pantau seluruh akun pengguna
                yang terdaftar dalam sistem CuacaPintar.
            </p>

            <section class="statistics">

                <div class="stat-card">
                    <p>Total Pengguna</p>
                    <h2>{{ $totalUsers }}</h2>
                </div>

                <div class="stat-card">
                    <p>Total Administrator</p>
                    <h2>{{ $totalAdmin }}</h2>
                </div>

                <div class="stat-card">
                    <p>Total User</p>
                    <h2>{{ $totalUser }}</h2>
                </div>

                <div class="stat-card">
                    <p>Akun Aktif</p>
                    <h2>{{ $totalAktif }}</h2>
                </div>

            </section>

            <section class="filter-card">

                <h3>Pencarian dan Filter Pengguna</h3>

                <form action="{{ route('admin.users.index') }}"
                    method="GET"
                    class="filter-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama atau email..."
                        value="{{ $search }}"
                        maxlength="100">

                    <select name="role">
                        <option value="">Semua Role</option>

                        <option value="admin"
                            {{ $role === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="user"
                            {{ $role === 'user' ? 'selected' : '' }}>
                            User
                        </option>
                    </select>

                    <select name="status">
                        <option value="">Semua Status</option>

                        <option value="aktif"
                            {{ $status === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ $status === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                        <option value="terkunci"
                            {{ $status === 'terkunci' ? 'selected' : '' }}>
                            Terkunci
                        </option>
                    </select>

                    <button type="submit" class="btn btn-search">
                        Cari
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                        class="btn btn-reset">
                        Reset
                    </a>

                </form>

            </section>

            <section class="table-card">

                <div class="table-heading">

                    <h3>Daftar Pengguna Terdaftar</h3>

                    <div style="
                        display: flex;
                        align-items: center;
                        gap: 15px;
                        flex-wrap: wrap;
                    ">

                        <span>
                            Ditemukan {{ $users->total() }} pengguna
                        </span>

                        <a href="{{ route('admin.users.create') }}"
                            class="btn btn-search">

                            + Tambah Pengguna

                        </a>

                    </div>

                </div>

                <div class="table-responsive">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pengguna</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Tanggal Terdaftar</th>
                                <th>Tindakan</th>nggal Terdaftar</th>
                            </tr>
                        </thead>


                        <tbody>

                            @forelse ($users as $index => $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $user->nama }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    @if ($user->role === 'admin')
                                    <span class="badge role-admin">
                                        Admin
                                    </span>
                                    @else
                                    <span class="badge role-user">
                                        User
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($user->status === 'aktif')
                                    <span class="badge status-aktif">
                                        Aktif
                                    </span>
                                    @elseif ($user->status === 'nonaktif')
                                    <span class="badge status-nonaktif">
                                        Nonaktif
                                    </span>
                                    @else
                                    <span class="badge status-terkunci">
                                        Terkunci
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $user->created_at
                                ? \Illuminate\Support\Carbon::parse($user->created_at)->format('d-m-Y H:i')
                                : '-' }}
                                </td>

                                {{-- KOLOM TINDAKAN DIMULAI DI SINI --}}


                                <td>

                                    @if ((int) $user->id !== (int) auth()->id())

                                    <div style="
                                        display: flex;
                                        flex-direction: column;
                                        gap: 10px;
                                        min-width: 190px;
                                    ">

                                        {{-- TOMBOL EDIT --}}

                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                            style="
                                                display: inline-block;
                                                padding: 8px 13px;
                                                background: #dbeafe;
                                                color: #1d4ed8;
                                                text-decoration: none;
                                                border-radius: 6px;
                                                font-size: 12px;
                                                font-weight: bold;
                                                text-align: center;
                                            ">
                                            Edit Pengguna
                                        </a>


                                        {{-- FORM UBAH STATUS --}}

                                        <form
                                            action="{{ route('admin.users.status', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin mengubah status akun ini?')"
                                            style="display: flex; gap: 5px;">

                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="status"
                                                aria-label="Status akun"
                                                style="
                                                padding: 8px;
                                                border: 1px solid #dce6ee;
                                                border-radius: 6px;
                                                font-size: 11px;
                                            ">

                                                <option value="aktif"
                                                    {{ $user->status === 'aktif' ? 'selected' : '' }}>
                                                    Aktif
                                                </option>

                                                <option value="nonaktif"
                                                    {{ $user->status === 'nonaktif' ? 'selected' : '' }}>
                                                    Nonaktif
                                                </option>

                                                <option value="terkunci"
                                                    {{ $user->status === 'terkunci' ? 'selected' : '' }}>
                                                    Terkunci
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                style="
                                                    padding: 8px 10px;
                                                    border: none;
                                                    border-radius: 6px;
                                                    background: #087eb8;
                                                    color: white;
                                                    font-size: 11px;
                                                    cursor: pointer;
                                                ">
                                                Ubah
                                            </button>

                                        </form>


                                        {{-- FORM HAPUS PENGGUNA --}}

                                        <form
                                            action="{{ route('admin.users.destroy', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('PERINGATAN: Akun dan riwayat pencarian pengguna ini akan dihapus permanen. Apakah kamu yakin?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                style="
                                                    width: 100%;
                                                    padding: 9px 12px;
                                                    border: none;
                                                    border-radius: 6px;
                                                    background: #dc3545;
                                                    color: white;
                                                    font-size: 12px;
                                                    font-weight: bold;
                                                    cursor: pointer;
                                                ">
                                                Hapus Pengguna
                                            </button>

                                        </form>

                                    </div>

                                    @else

                                    <span style="
                                        color: #8293a3;
                                        font-size: 12px;
                                        font-style: italic;
                                    ">
                                        Akun Anda
                                    </span>

                                    @endif

                                </td>


                                {{-- KOLOM TINDAKAN SELESAI DI SINI --}}

                            </tr>

                            @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Tidak ada data pengguna yang ditemukan.
                                </td>
                            </tr>

                            @endforelse

                        </tbody>


                    </table>

                </div>

                <div class="pagination">
                    {{ $users->links() }}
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
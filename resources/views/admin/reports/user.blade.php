<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #333;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .role {
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .role-admin {
            background-color: #f8d7da;
            color: #721c24;
        }
        .role-petugas {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .role-peminjam {
            background-color: #d4edda;
            color: #155724;
        }
        .status-active {
            color: #155724;
            font-weight: bold;
        }
        .status-inactive {
            color: #721c24;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA USERS</h1>
        <p>Filter Role: {{ request('role') ? ucfirst(request('role')) : 'Semua Role' }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        <span class="role role-{{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->address ? \Illuminate\Support\Str::limit($user->address, 50) : '-' }}</td>
                    <td class="text-center">
                        @if($user->email_verified_at)
                            <span class="status-active">Aktif</span>
                        @else
                            <span class="status-inactive">Belum Aktif</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $user->peminjaman()->count() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data user</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->count() > 0)
        <div class="summary">
            <p><strong>Total Users:</strong> {{ $users->count() }}</p>
            <p><strong>Admin:</strong> {{ $users->where('role', 'admin')->count() }}</p>
            <p><strong>Petugas:</strong> {{ $users->where('role', 'petugas')->count() }}</p>
            <p><strong>Peminjam:</strong> {{ $users->where('role', 'peminjam')->count() }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis dari Sistem Peminjaman Alat Motor</p>
    </div>
</body>
</html>

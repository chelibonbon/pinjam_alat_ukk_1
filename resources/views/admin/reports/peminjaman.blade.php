<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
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
        .status {
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .status-borrowed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-returned {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .status-rejected {
            background-color: #f8d7da;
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
        <h1>LAPORAN PEMINJAMAN ALAT MOTOR</h1>
        <p>Periode: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Semua' }} - {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Semua' }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Alat Motor</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Total Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->code }}</td>
                    <td>
                        <strong>{{ $item->user->name }}</strong><br>
                        <small>{{ $item->user->email }}</small>
                    </td>
                    <td>
                        <strong>{{ $item->alatMotor->name }}</strong><br>
                        <small>{{ $item->alatMotor->code }}</small>
                    </td>
                    <td class="text-center">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="text-center">{{ $item->tanggal_kembali->format('d M Y') }}</td>
                    <td class="text-right">Rp {{ number_format($item->total_cost, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="status status-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($peminjaman->count() > 0)
        <div class="summary">
            <p><strong>Total Transaksi:</strong> {{ $peminjaman->count() }}</p>
            <p><strong>Total Pendapatan:</strong> Rp {{ number_format($peminjaman->where('status', 'returned')->sum('total_cost'), 0, ',', '.') }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis dari Sistem Peminjaman Alat Motor</p>
    </div>
</body>
</html>

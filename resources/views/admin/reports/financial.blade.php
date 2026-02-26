<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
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
        .summary-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-box h3 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 16px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .summary-item {
            text-align: center;
            padding: 10px;
            background-color: white;
            border-radius: 3px;
            border: 1px solid #e9ecef;
        }
        .summary-item .label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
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
        <h1>LAPORAN KEUANGAN</h1>
        <p>Periode: {{ ucfirst($period) }} ({{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }})</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <h3>Ringkasan Keuangan</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Transaksi</div>
                <div class="value">{{ $peminjaman->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Pendapatan Sewa</div>
                <div class="value">Rp {{ number_format($peminjaman->where('status', 'returned')->sum('total_cost'), 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Denda</div>
                <div class="value">Rp {{ number_format($peminjaman->sum('late_fee'), 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pendapatan</div>
                <div class="value">Rp {{ number_format($peminjaman->where('status', 'returned')->sum('total_cost') + $peminjaman->sum('late_fee'), 0, ',', '.') }}</div>
            </div>
        </div>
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
                <th>Biaya Sewa</th>
                <th>Denda</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->code }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->alatMotor->name }}</td>
                    <td class="text-center">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="text-center">{{ $item->tanggal_kembali->format('d M Y') }}</td>
                    <td class="text-right">Rp {{ number_format($item->total_cost, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->late_fee ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format(($item->total_cost ?? 0) + ($item->late_fee ?? 0), 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="status status-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($peminjaman->count() > 0)
        <div class="summary-box">
            <h3>Statistik per Status</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="label">Pending</div>
                    <div class="value">{{ $peminjaman->where('status', 'pending')->count() }}</div>
                </div>
                <div class="summary-item">
                    <div class="label">Approved</div>
                    <div class="value">{{ $peminjaman->where('status', 'approved')->count() }}</div>
                </div>
                <div class="summary-item">
                    <div class="label">Borrowed</div>
                    <div class="value">{{ $peminjaman->where('status', 'borrowed')->count() }}</div>
                </div>
                <div class="summary-item">
                    <div class="label">Returned</div>
                    <div class="value">{{ $peminjaman->where('status', 'returned')->count() }}</div>
                </div>
            </div>
        </div>
    @endif

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis dari Sistem Peminjaman Alat Motor</p>
    </div>
</body>
</html>

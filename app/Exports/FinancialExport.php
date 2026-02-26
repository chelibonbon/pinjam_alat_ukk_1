<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialExport implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles, WithCalculatedFormulas
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        return Peminjaman::with(['user', 'alatMotor'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate]);
    }

    public function headings(): array
    {
        return [
            'Kode Peminjaman',
            'Peminjam',
            'Alat Motor',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Biaya Sewa',
            'Denda Keterlambatan',
            'Total Pembayaran',
            'Status',
            'Profit Margin (%)'
        ];
    }

    public function map($peminjaman): array
    {
        $profitMargin = $peminjaman->total_cost > 0 ? 
            (($peminjaman->total_cost - ($peminjaman->alatMotor->daily_rate * 1)) / $peminjaman->total_cost) * 100 : 0;

        return [
            $peminjaman->code,
            $peminjaman->user->name,
            $peminjaman->alatMotor->name,
            $peminjaman->tanggal_pinjam->format('d M Y'),
            $peminjaman->tanggal_kembali->format('d M Y'),
            $peminjaman->total_cost,
            $peminjaman->late_fee ?? 0,
            $peminjaman->total_payment ?? $peminjaman->total_cost,
            ucfirst($peminjaman->status),
            round($profitMargin, 2) . '%'
        ];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0D9488']],
            ],
        ];
    }
}

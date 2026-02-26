<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeminjamanExport implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function query()
    {
        $query = Peminjaman::with(['user', 'alatMotor']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Kode Peminjaman',
            'Peminjam',
            'Email Peminjam',
            'Alat Motor',
            'Kode Alat',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Total Biaya',
            'Status',
            'Tanggal Dibuat'
        ];
    }

    public function map($peminjaman): array
    {
        return [
            $peminjaman->code,
            $peminjaman->user->name,
            $peminjaman->user->email,
            $peminjaman->alatMotor->name,
            $peminjaman->alatMotor->code,
            $peminjaman->tanggal_pinjam->format('d M Y'),
            $peminjaman->tanggal_kembali->format('d M Y'),
            'Rp ' . number_format($peminjaman->total_cost, 0, ',', '.'),
            ucfirst($peminjaman->status),
            $peminjaman->created_at->format('d M Y H:i')
        ];
    }

    public function title(): string
    {
        return 'Laporan Peminjaman';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']],
            ],
        ];
    }
}

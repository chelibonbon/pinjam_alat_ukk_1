<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserExport implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    protected $role;

    public function __construct($role = null)
    {
        $this->role = $role;
    }

    public function query()
    {
        $query = User::query();

        if ($this->role) {
            $query->where('role', $this->role);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Role',
            'No Telepon',
            'Alamat',
            'Status Aktif',
            'Total Peminjaman',
            'Tanggal Dibuat'
        ];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->email,
            ucfirst($user->role),
            $user->phone ?? '-',
            $user->address ?? '-',
            $user->email_verified_at ? 'Aktif' : 'Belum Aktif',
            $user->peminjaman()->count(),
            $user->created_at->format('d M Y H:i')
        ];
    }

    public function title(): string
    {
        return 'Laporan Users';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '7C3AED']],
            ],
        ];
    }
}

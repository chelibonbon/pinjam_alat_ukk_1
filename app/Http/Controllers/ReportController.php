<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Exports\PeminjamanExport;
use App\Exports\UserExport;
use App\Exports\FinancialExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function print(Request $request)
    {
        $type = $request->type;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        switch ($type) {
            case 'peminjaman':
                return $this->printPeminjamanReport($startDate, $endDate);
            case 'user':
                return $this->printUserReport();
            case 'financial':
                return $this->printFinancialReport($request);
            default:
                return back()->with('error', 'Invalid report type.');
        }
    }

    public function export(Request $request)
    {
        $type = $request->type;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        switch ($type) {
            case 'peminjaman':
                return $this->exportPeminjamanExcel($startDate, $endDate, $request->status);
            case 'user':
                return $this->exportUserExcel($request->role);
            case 'financial':
                return $this->exportFinancialExcel($request);
            default:
                return back()->with('error', 'Invalid export type.');
        }
    }

    private function printPeminjamanReport($startDate, $endDate)
    {
        $query = Peminjaman::with(['user', 'alatMotor']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $peminjaman = $query->get();

        $pdf = PDF::loadView('admin.reports.peminjaman', compact('peminjaman', 'startDate', 'endDate'));
        return $pdf->download('peminjaman-report.pdf');
    }

    private function printUserReport()
    {
        $query = User::query();
        
        if (request('role')) {
            $query->where('role', request('role'));
        }
        
        $users = $query->get();

        $pdf = PDF::loadView('admin.reports.user', compact('users'));
        return $pdf->download('user-report.pdf');
    }

    private function printFinancialReport(Request $request)
    {
        $period = $request->period;
        
        // Calculate date range based on period
        $startDate = now();
        $endDate = now();
        
        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                $endDate = now()->endOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            case 'custom':
                $startDate = $request->start_date ? \Carbon\Carbon::parse($request->start_date) : now()->startOfMonth();
                $endDate = $request->end_date ? \Carbon\Carbon::parse($request->end_date) : now();
                break;
        }

        $peminjaman = Peminjaman::with(['user', 'alatMotor'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $pdf = PDF::loadView('admin.reports.financial', compact('peminjaman', 'startDate', 'endDate', 'period'));
        return $pdf->download('financial-report.pdf');
    }

    // Excel Export Methods
    private function exportPeminjamanExcel($startDate, $endDate, $status)
    {
        return Excel::download(new PeminjamanExport($startDate, $endDate, $status), 'peminjaman-report.xlsx');
    }

    private function exportUserExcel($role)
    {
        return Excel::download(new UserExport($role), 'users-report.xlsx');
    }

    private function exportFinancialExcel(Request $request)
    {
        $period = $request->period;
        
        // Calculate date range based on period
        $startDate = now();
        $endDate = now();
        
        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                $endDate = now()->endOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            case 'custom':
                $startDate = $request->start_date ? \Carbon\Carbon::parse($request->start_date) : now()->startOfMonth();
                $endDate = $request->end_date ? \Carbon\Carbon::parse($request->end_date) : now();
                break;
        }

        return Excel::download(new FinancialExport($startDate, $endDate), 'financial-report.xlsx');
    }
}

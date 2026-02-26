<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AlatMotor;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\ActivityLog;
use App\Models\Kategori;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_peminjaman' => Peminjaman::count(),
            'total_pengembalian' => Pengembalian::count(),
            'active_peminjaman' => Peminjaman::where('status', 'borrowed')->count(),
            'pending_peminjaman' => Peminjaman::where('status', 'pending')->count(),
            'available_tools' => AlatMotor::where('status', 'available')->where('available', '>', 0)->count(),
            'total_alat_motors' => AlatMotor::count(),
            'pending_pengembalian' => Pengembalian::whereNull('processed_by')->count(),
            'today_pengembalian' => Pengembalian::whereDate('tanggal_pengembalian', today())->count(),
        ];

        $recentActivities = ActivityLog::with('user')
            ->where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();

        $recentPeminjaman = Peminjaman::with(['user', 'alatMotor'])
            ->latest()
            ->take(5)
            ->get();

        $recentPengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alatMotor', 'processedBy'])
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact('stats', 'recentActivities', 'recentPeminjaman', 'recentPengembalian'));
    }

    public function peminjamenIndex()
    {
        $stats = [
            'total' => Peminjaman::count(),
            'pending' => Peminjaman::where('status', 'pending')->count(),
            'approved' => Peminjaman::where('status', 'approved')->count(),
            'borrowed' => Peminjaman::where('status', 'borrowed')->count(),
        ];

        $peminjamen = Peminjaman::with(['user', 'alatMotor'])
            ->latest()
            ->paginate(10);

        return view('petugas.peminjamen.index', compact('peminjamen', 'stats'));
    }

    public function peminjamenCreate()
    {
        $users = \App\Models\User::whereHas('roles', function($query) {
            $query->where('name', 'peminjam');
        })->get();
        
        $alatMotors = AlatMotor::where('available', '>', 0)->get();
        
        return view('petugas.peminjamen.create', compact('users', 'alatMotors'));
    }

    public function pengembaliansIndex()
    {
        $stats = [
            'total' => Pengembalian::count(),
            'processed' => Pengembalian::whereNotNull('processed_by')->count(),
            'pending' => Pengembalian::whereNull('processed_by')->count(),
            'late' => Pengembalian::where('late_days', '>', 0)->count(),
        ];

        $pengembalians = Pengembalian::with(['peminjaman.user', 'peminjaman.alatMotor', 'processedBy'])
            ->latest()
            ->paginate(10);

        return view('petugas.pengembalians.index', compact('pengembalians', 'stats'));
    }

    public function pengembaliansCreate()
    {
        $borrowedItems = Peminjaman::with(['user', 'alatMotor'])
            ->whereIn('status', ['approved', 'borrowed'])
            ->get();
            
        return view('petugas.pengembalians.create', compact('borrowedItems'));
    }

    public function reports()
    {
        $stats = [
            'total_peminjaman' => Peminjaman::count(),
            'total_pengembalian' => Pengembalian::count(),
            'total_alat_motors' => AlatMotor::count(),
            'total_revenue' => Peminjaman::sum('total_cost') + Pengembalian::sum('late_fee'),
        ];

        $recentActivities = ActivityLog::with('user')
            ->where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();

        return view('petugas.reports', compact('stats', 'recentActivities'));
    }
}

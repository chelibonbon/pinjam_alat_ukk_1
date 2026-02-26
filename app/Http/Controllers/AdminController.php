<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AlatMotor;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\ActivityLog;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_alat_motors' => AlatMotor::count(),
            'total_peminjaman' => Peminjaman::count(),
            'total_pengembalian' => Pengembalian::count(),
            'total_revenue' => Peminjaman::sum('total_cost') + Pengembalian::sum('late_fee'),
            'active_peminjaman' => Peminjaman::where('status', 'borrowed')->count(),
            'pending_peminjaman' => Peminjaman::where('status', 'pending')->count(),
            'available_tools' => AlatMotor::where('status', 'available')->where('available', '>', 0)->count(),
        ];

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        $recentPeminjaman = Peminjaman::with(['user', 'alatMotor'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentActivities', 'recentPeminjaman'));
    }
}

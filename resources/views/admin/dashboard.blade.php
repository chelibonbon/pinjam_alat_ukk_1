@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Monitor dan kelola sistem peminjaman alat motor')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Alat Motor -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Alat Motor</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_alat_motors'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-tools mr-1"></i>
                        Inventory tersedia
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-tools text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Peminjaman -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Peminjaman</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_peminjaman'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-handshake mr-1"></i>
                        Semua transaksi
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-handshake text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengembalian -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pengembalian</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_pengembalian'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-undo mr-1"></i>
                        Selesai diproses
                    </p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-undo text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-chart-line mr-1"></i>
                        Sewa + Denda
                    </p>
                </div>
                <div class="bg-orange-100 rounded-full p-4">
                    <i class="fas fa-chart-line text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart Section -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-bar mr-2 text-indigo-600"></i>
                    Statistik Peminjaman
                </h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition-colors">
                        Minggu
                    </button>
                    <button class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        Bulan
                    </button>
                    <button class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        Tahun
                    </button>
                </div>
            </div>
            <div class="h-64 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-chart-line text-4xl text-indigo-300 mb-3"></i>
                    <p class="text-gray-500">Grafik akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-400 mt-1">Integrasi Chart.js atau library lainnya</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                <i class="fas fa-bolt mr-2 text-yellow-500"></i>
                Aksi Cepat
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.peminjamen.create') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg hover:from-blue-100 hover:to-blue-200 transition-all duration-200 group">
                    <div class="flex items-center">
                        <div class="bg-blue-500 text-white rounded-lg p-2 mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-plus text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-700">Tambah Peminjaman</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                </a>

                <a href="{{ route('admin.alat-motors.create') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg hover:from-green-100 hover:to-green-200 transition-all duration-200 group">
                    <div class="flex items-center">
                        <div class="bg-green-500 text-white rounded-lg p-2 mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-tools text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-700">Tambah Alat Motor</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-green-600 transition-colors"></i>
                </a>

                <a href="{{ route('admin.users.create') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg hover:from-purple-100 hover:to-purple-200 transition-all duration-200 group">
                    <div class="flex items-center">
                        <div class="bg-purple-500 text-white rounded-lg p-2 mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-plus text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-700">Tambah User</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-purple-600 transition-colors"></i>
                </a>

                <a href="{{ route('admin.reports') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg hover:from-orange-100 hover:to-orange-200 transition-all duration-200 group">
                    <div class="flex items-center">
                        <div class="bg-orange-500 text-white rounded-lg p-2 mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-file-pdf text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-700">Generate Laporan</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-orange-600 transition-colors"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-history mr-2 text-indigo-600"></i>
                Aktivitas Terbaru
            </h3>
            <a href="{{ route('admin.activity-logs') }}" 
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                Lihat Semua →
            </a>
        </div>
        
        <div class="space-y-3">
            @forelse($recentActivities as $activity)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="flex items-center">
                        <div class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-4">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $activity->user?->name ?? 'System' }}</p>
                            <p class="text-sm text-gray-600">{{ $activity->description }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">{{ $activity->created_at->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $activity->created_at->format('H:i') }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-history text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">Belum ada aktivitas terbaru</p>
                    <p class="text-sm text-gray-400 mt-1">Aktivitas akan muncul di sini</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection

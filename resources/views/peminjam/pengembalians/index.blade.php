@extends('layouts.app')

@section('title', 'Riwayat Pengembalian')
@section('page-title', 'Riwayat Pengembalian')
@section('page-description', 'Lihat riwayat pengembalian alat motor Anda')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold text-gray-800">Riwayat Pengembalian</h2>
        <p class="text-sm text-gray-500">Total {{ $pengembalians->count() }} transaksi pengembalian</p>
    </div>
    <a href="{{ route('peminjam.pengembalians.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-medium py-2 px-4 rounded-lg shadow-lg transition-all duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Ajukan Pengembalian
    </a>
</div>

<!-- Pengembalian Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Daftar Pengembalian</h3>
            <div class="text-white text-sm">
                Showing {{ $pengembalians->firstItem() }}-{{ $pengembalians->lastItem() }} of {{ $pengembalians->total() }} results
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Peminjaman</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat Motor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengembalian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denda Keterlambatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($pengembalians as $pengembalian)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->code }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $pengembalian->peminjaman->alatMotor->name }}</div>
                            <div class="text-sm text-gray-500">{{ $pengembalian->peminjaman->alatMotor->code }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $pengembalian->tanggal_pengembalian->format('d M Y') }}</div>
                            @if($pengembalian->late_days > 0)
                                <div class="text-sm text-red-600">{{ $pengembalian->late_days }} hari terlambat</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-red-600">Rp {{ number_format($pengembalian->late_fee, 0, ',', '.') }}</div>
                            @if($pengembalian->late_days > 0)
                                <div class="text-xs text-red-500">{{ $pengembalian->late_days }} hari terlambat</div>
                            @else
                                <div class="text-xs text-green-500">Tepat waktu</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-green-600">Rp {{ number_format($pengembalian->total_payment, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($pengembalian->processed_by)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Disetujui
                                </span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>Menunggu Persetujuan
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('peminjam.pengembalians.show', $pengembalian) }}" class="text-purple-600 hover:text-purple-900 flex items-center">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-undo text-4xl mb-3"></i>
                                <p class="text-lg font-medium">Belum ada riwayat pengembalian</p>
                                <p class="text-sm">Anda belum pernah mengajukan pengembalian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($pengembalians->hasPages())
        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
            {{ $pengembalians->links() }}
        </div>
    @endif
</div>

@endsection

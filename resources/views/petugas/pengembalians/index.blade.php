@extends('layouts.app')

@section('title', 'Data Pengembalian')
@section('page-title', 'Data Pengembalian')
@section('page-description', 'Kelola semua transaksi pengembalian alat motor')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold text-gray-800">Data Pengembalian</h2>
        <p class="text-sm text-gray-500">Total {{ $pengembalians->count() }} transaksi pengembalian</p>
    </div>
    <a href="{{ route('petugas.pengembalians.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium py-2 px-4 rounded-lg shadow-lg transition-all duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Proses Pengembalian
    </a>
</div>


<!-- Pengembalian Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat Motor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengembalian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denda Keterlambatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pembayaran</th>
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
                            <div class="flex items-center">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $pengembalian->peminjaman->user->email }}</div>
                                </div>
                            </div>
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('petugas.pengembalians.show', $pengembalian) }}" class="text-green-600 hover:text-green-900 flex items-center">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                <a href="{{ route('petugas.pengembalians.edit', $pengembalian) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('petugas.pengembalians.destroy', $pengembalian) }}" class="inline" onsubmit="return confirm('Hapus data pengembalian ini?')">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900 flex items-center">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-undo text-4xl mb-3"></i>
                                <p class="text-lg font-medium">Tidak ada data pengembalian</p>
                                <p class="text-sm">Belum ada transaksi pengembalian yang diproses</p>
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

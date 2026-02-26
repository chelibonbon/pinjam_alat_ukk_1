@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('page-description', 'Kelola semua transaksi peminjaman alat motor')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold text-gray-800">Data Peminjaman</h2>
        <p class="text-sm text-gray-500">Total {{ $peminjamen->count() }} transaksi</p>
    </div>
    <a href="{{ route('petugas.peminjamen.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-lg transition-all duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Tambah Peminjaman
    </a>
</div>


<!-- Peminjaman Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Daftar Peminjaman</h3>
            <div class="text-white text-sm">
                Showing {{ $peminjamen->firstItem() }}-{{ $peminjamen->lastItem() }} of {{ $peminjamen->total() }} results
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat Motor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($peminjamen as $peminjaman)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $peminjaman->code }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                              
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $peminjaman->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $peminjaman->alatMotor->name }}</div>
                            <div class="text-sm text-gray-500">{{ $peminjaman->alatMotor->code }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</div>
                            @if($peminjaman->tanggal_pengembalian)
                                <div class="text-sm text-green-600">Returned: {{ $peminjaman->tanggal_pengembalian->format('d M Y') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-green-600">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</div>
                            @if($peminjaman->late_fee > 0)
                                <div class="text-sm text-red-600">Denda: Rp {{ number_format($peminjaman->late_fee, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                                @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                                @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('petugas.peminjamen.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                @if($peminjaman->status == 'pending')
                                    <form method="POST" action="{{ route('petugas.peminjamen.approve', $peminjaman) }}" class="inline" onsubmit="return confirm('Setujui peminjaman ini?')">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 flex items-center">
                                            <i class="fas fa-check mr-1"></i>Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('petugas.peminjamen.reject', $peminjaman) }}" class="inline" onsubmit="return confirm('Tolak peminjaman ini?')">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-900 flex items-center">
                                            <i class="fas fa-times mr-1"></i>Reject
                                        </button>
                                    </form>
                                @elseif($peminjaman->status == 'approved')
                                    <form method="POST" action="{{ route('petugas.peminjamen.mark-borrowed', $peminjaman) }}" class="inline" onsubmit="return confirm('Tandai sebagai sedang dipinjam?')">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-900 flex items-center">
                                            <i class="fas fa-handshake mr-1"></i>Mark as Borrowed
                                        </button>
                                    </form>
                                @elseif($peminjaman->status == 'borrowed')
                                    <form method="POST" action="{{ route('petugas.peminjamen.return', $peminjaman) }}" class="inline" onsubmit="return confirm('Proses pengembalian?')">
                                        @csrf
                                        <button type="submit" class="text-purple-600 hover:text-purple-900 flex items-center">
                                            <i class="fas fa-undo mr-1"></i>Return
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-handshake text-4xl mb-3"></i>
                                <p class="text-lg font-medium">Tidak ada data peminjaman</p>
                                <p class="text-sm">Belum ada transaksi peminjaman yang tercatat</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($peminjamen->hasPages())
        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
            {{ $peminjamen->links() }}
        </div>
    @endif
</div>

@endsection

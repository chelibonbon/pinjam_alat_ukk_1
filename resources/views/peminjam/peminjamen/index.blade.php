@extends('layouts.app')

@section('title', 'Data Peminjaman Saya')
@section('page-title', 'Data Peminjaman Saya')
@section('page-description', 'Kelola semua transaksi peminjaman alat motor Anda')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold text-gray-800">Data Peminjaman Saya</h2>
        <p class="text-sm text-gray-500">Total {{ $peminjamen->count() }} transaksi</p>
    </div>
    <a href="{{ route('peminjam.peminjamen.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-lg transition-all duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Ajukan Peminjaman
    </a>
</div>

<!-- Search and Filter -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <form method="GET" action="{{ route('peminjam.peminjamen.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Cari kode atau alat...">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Peminjaman Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Daftar Peminjaman Saya</h3>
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
                                <a href="{{ route('peminjam.peminjamen.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                @if($peminjaman->status == 'pending')
                                    <a href="{{ route('peminjam.peminjamen.edit', $peminjaman) }}" class="text-yellow-600 hover:text-yellow-900 flex items-center">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                @endif
                                @if($peminjaman->status == 'borrowed')
                                    <form method="POST" action="{{ route('peminjam.peminjamen.return', $peminjaman) }}" class="inline" onsubmit="return confirm('Ajukan pengembalian alat ini?')">
                                        @csrf
                                        <button type="submit" class="text-purple-600 hover:text-purple-900 flex items-center">
                                            <i class="fas fa-undo mr-1"></i>Kembalikan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-handshake text-4xl mb-3"></i>
                                <p class="text-lg font-medium">Belum ada data peminjaman</p>
                                <p class="text-sm">Anda belum memiliki transaksi peminjaman</p>
                                <a href="{{ route('peminjam.peminjamen.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors">
                                    <i class="fas fa-plus mr-2"></i>Ajukan Peminjaman Pertama
                                </a>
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

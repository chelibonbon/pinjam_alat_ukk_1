@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('page-description', 'Informasi lengkap transaksi peminjaman')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Detail Peminjaman</h2>
            <p class="text-sm text-gray-500">Kode: {{ $peminjaman->code }}</p>
        </div>
        <div class="flex space-x-3">
            @if($peminjaman->status == 'pending')
                <a href="{{ route('peminjam.peminjamen.edit', $peminjaman) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
            @endif
            @if($peminjaman->status == 'borrowed')
                <form method="POST" action="{{ route('peminjam.peminjamen.return', $peminjaman) }}" class="inline" onsubmit="return confirm('Ajukan pengembalian alat ini?')">
                    @csrf
                    <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center">
                        <i class="fas fa-undo mr-2"></i>Ajukan Pengembalian
                    </button>
                </form>
            @endif
            <a href="{{ route('peminjam.peminjamen.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<!-- Detail Card -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-white">Informasi Peminjaman</h3>
            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                @else bg-red-100 text-red-800 @endif">
                {{ ucfirst($peminjaman->status) }}
            </span>
        </div>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Informasi Peminjam -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Peminjam</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama:</span>
                        <span class="font-medium">{{ $peminjaman->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-medium">{{ $peminjaman->user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Telepon:</span>
                        <span class="font-medium">{{ $peminjaman->user->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Informasi Alat Motor -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Alat Motor</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama Alat:</span>
                        <span class="font-medium">{{ $peminjaman->alatMotor->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kode:</span>
                        <span class="font-medium">{{ $peminjaman->alatMotor->code }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Merek:</span>
                        <span class="font-medium">{{ $peminjaman->alatMotor->brand }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kategori:</span>
                        <span class="font-medium">{{ $peminjaman->alatMotor->kategori->name }}</span>
                    </div>
                </div>
            </div>

            <!-- Informasi Waktu -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Waktu</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal Pinjam:</span>
                        <span class="font-medium">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal Kembali:</span>
                        <span class="font-medium">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Lama Pinjam:</span>
                        <span class="font-medium">{{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) + 1 }} hari</span>
                    </div>
                    @if($peminjaman->tanggal_pengembalian)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Dikembalikan:</span>
                            <span class="font-medium text-green-600">{{ $peminjaman->tanggal_pengembalian->format('d M Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informasi Biaya -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Biaya</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Harga Sewa/Hari:</span>
                        <span class="font-medium">Rp {{ number_format($peminjaman->alatMotor->daily_rate, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Biaya:</span>
                        <span class="font-bold text-green-600">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</span>
                    </div>
                    @if($peminjaman->late_fee > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Denda Keterlambatan:</span>
                            <span class="font-bold text-red-600">Rp {{ number_format($peminjaman->late_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($peminjaman->total_payment)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Pembayaran:</span>
                            <span class="font-bold text-blue-600">Rp {{ number_format($peminjaman->total_payment, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Catatan -->
        @if($peminjaman->notes)
            <div class="mt-6 pt-6 border-t">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Catatan</h4>
                <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $peminjaman->notes }}</p>
            </div>
        @endif

        <!-- Timeline Status -->
        <div class="mt-6 pt-6 border-t">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Riwayat Status</h4>
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                    <div>
                        <span class="font-medium">Diajukan</span>
                        <span class="text-gray-500 text-sm ml-2">{{ $peminjaman->created_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
                @if($peminjaman->approved_at)
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <div>
                            <span class="font-medium">Disetujui</span>
                            <span class="text-gray-500 text-sm ml-2">{{ $peminjaman->approved_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                @if($peminjaman->borrowed_at)
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                        <div>
                            <span class="font-medium">Dipinjam</span>
                            <span class="text-gray-500 text-sm ml-2">{{ $peminjaman->borrowed_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                @if($peminjaman->returned_at)
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                        <div>
                            <span class="font-medium">Dikembalikan</span>
                            <span class="text-gray-500 text-sm ml-2">{{ $peminjaman->returned_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                @if($peminjaman->rejected_at)
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <div>
                            <span class="font-medium">Ditolak</span>
                            <span class="text-gray-500 text-sm ml-2">{{ $peminjaman->rejected_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

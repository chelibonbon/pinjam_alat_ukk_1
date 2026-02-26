@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')
@section('page-description', 'Informasi lengkap transaksi pengembalian')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Detail Pengembalian</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.pengembalians.edit', $pengembalian) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.pengembalians.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Peminjaman Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-handshake mr-2"></i>Informasi Peminjaman
                    </h5>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Kode Peminjaman</p>
                            <p class="font-semibold text-gray-800">{{ $pengembalian->peminjaman->code }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Peminjam</p>
                            <div class="flex items-center mt-1">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold text-xs">{{ strtoupper(substr($pengembalian->peminjaman->user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $pengembalian->peminjaman->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $pengembalian->peminjaman->user->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Alat Motor</p>
                            <p class="font-medium text-gray-800">{{ $pengembalian->peminjaman->alatMotor->name }}</p>
                            <p class="text-sm text-gray-500">{{ $pengembalian->peminjaman->alatMotor->code }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-undo mr-2"></i>Informasi Pengembalian
                    </h5>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Pengembalian</p>
                            <p class="font-semibold text-gray-800">{{ $pengembalian->tanggal_pengembalian->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kondisi Alat</p>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                @if($pengembalian->condition == 'good') bg-green-100 text-green-800
                                @elseif($pengembalian->condition == 'damaged') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $pengembalian->condition_label }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Diproses Oleh</p>
                            @if($pengembalian->processedBy)
                                <p class="font-medium text-gray-800">{{ $pengembalian->processedBy->name }}</p>
                                <p class="text-sm text-gray-500">{{ $pengembalian->processedBy->email }}</p>
                            @else
                                <p class="text-sm text-gray-400">-</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Date Information -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <h5 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-calendar mr-2"></i>Informasi Tanggal
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Tanggal Pinjam</p>
                        <p class="font-semibold text-gray-800">{{ $pengembalian->peminjaman->tanggal_pinjam->format('d M Y') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Tanggal Kembali (Rencana)</p>
                        <p class="font-semibold text-gray-800">{{ $pengembalian->peminjaman->tanggal_kembali->format('d M Y') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-undo text-purple-600 text-xl"></i>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Tanggal Pengembalian</p>
                        <p class="font-semibold text-gray-800">{{ $pengembalian->tanggal_pengembalian->format('d M Y') }}</p>
                        @if($pengembalian->late_days > 0)
                            <p class="text-xs text-red-600 mt-1">{{ $pengembalian->late_days }} hari terlambat</p>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Cost Breakdown -->
            <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-6 mb-8">
                <h5 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-calculator mr-2"></i>Rincian Biaya
                </h5>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600">Biaya Sewa</span>
                        <span class="font-medium">Rp {{ number_format($pengembalian->peminjaman->total_cost, 0, ',', '.') }}</span>
                    </div>
                    @if($pengembalian->late_fee > 0)
                        <div class="flex justify-between items-center py-2 border-b border-red-200">
                            <span class="text-red-600">Denda Keterlambatan ({{ $pengembalian->late_days }} hari)</span>
                            <span class="font-medium text-red-600">Rp {{ number_format($pengembalian->late_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($pengembalian->damage_fee > 0)
                        <div class="flex justify-between items-center py-2 border-b border-orange-200">
                            <span class="text-orange-600">Biaya Kerusakan</span>
                            <span class="font-medium text-orange-600">Rp {{ number_format($pengembalian->damage_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center py-3">
                        <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                        <span class="text-xl font-bold text-green-600">Rp {{ number_format($pengembalian->total_payment, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Notes -->
            @if($pengembalian->notes)
                <div class="bg-blue-50 rounded-xl p-6 mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-sticky-note mr-2"></i>Catatan
                    </h5>
                    <p class="text-gray-600">{{ $pengembalian->notes }}</p>
                </div>
            @endif
            
            <!-- Timeline -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <h5 class="text-lg font-semibold text-white">Timeline Aktivitas</h5>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Peminjaman Created -->
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-plus text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Peminjaman dibuat</p>
                                <p class="text-xs text-gray-500">{{ $pengembalian->peminjaman->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <!-- Peminjaman Approved -->
                        @if($pengembalian->peminjaman->approved_at)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Peminjaman disetujui</p>
                                    <p class="text-xs text-gray-500">{{ $pengembalian->peminjaman->approved_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Peminjaman Borrowed -->
                        @if($pengembalian->peminjaman->borrowed_at)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-handshake text-purple-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Alat dipinjam</p>
                                    <p class="text-xs text-gray-500">{{ $pengembalian->peminjaman->borrowed_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Pengembalian Processed -->
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-undo text-teal-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Pengembalian diproses</p>
                                <p class="text-xs text-gray-500">{{ $pengembalian->created_at->format('d M Y H:i') }}</p>
                                @if($pengembalian->late_days > 0)
                                    <p class="text-xs text-red-500 mt-1">Terlambat {{ $pengembalian->late_days }} hari</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

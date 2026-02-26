@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('page-description', 'Informasi lengkap transaksi peminjaman')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Detail Peminjaman</h3>
                <div class="flex space-x-2">
                    @if($peminjaman->status == 'pending')
                        <form method="POST" action="{{ route('admin.peminjamen.approve', $peminjaman) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm transition-all">
                                <i class="fas fa-check mr-1"></i>Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.peminjamen.reject', $peminjaman) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm transition-all">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                        </form>
                    @elseif($peminjaman->status == 'borrowed')
                        <form method="POST" action="{{ route('admin.peminjamen.return', $peminjaman) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm transition-all">
                                <i class="fas fa-undo mr-1"></i>Process Return
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.peminjamen.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Status Badge -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <h4 class="text-2xl font-bold text-gray-800">{{ $peminjaman->code }}</h4>
                        <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full
                            @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                            @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                            @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Dibuat: {{ $peminjaman->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Main Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- User Info -->
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-user mr-2"></i>Informasi Peminjam
                    </h5>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold">{{ strtoupper(substr($peminjaman->user->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $peminjaman->user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $peminjaman->user->email }}</p>
                            </div>
                        </div>
                        @if($peminjaman->user->phone)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-phone mr-2"></i>{{ $peminjaman->user->phone }}
                            </div>
                        @endif
                        @if($peminjaman->user->address)
                            <div class="flex items-start text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt mr-2 mt-1"></i>
                                <span>{{ $peminjaman->user->address }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Tool Info -->
                <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-tools mr-2"></i>Informasi Alat
                    </h5>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $peminjaman->alatMotor->name }}</p>
                                <p class="text-sm text-gray-500">Kode: {{ $peminjaman->alatMotor->code }}</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-teal-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                        </div>
                        <div class="text-sm text-gray-600">
                            <p><strong>Kategori:</strong> {{ $peminjaman->alatMotor->kategori->name }}</p>
                            <p><strong>Harga Sewa:</strong> Rp {{ number_format($peminjaman->alatMotor->daily_rate, 0, ',', '.') }}/hari</p>
                            <p><strong>Denda:</strong> Rp {{ number_format($peminjaman->alatMotor->late_fee_per_day, 0, ',', '.') }}/hari</p>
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
                        <p class="font-semibold text-gray-800">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Tanggal Kembali</p>
                        <p class="font-semibold text-gray-800">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Durasi</p>
                        <p class="font-semibold text-gray-800">{{ $peminjaman->duration }} hari</p>
                    </div>
                </div>
            </div>
            
            <!-- Cost Calculation -->
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 mb-8">
                <h5 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-calculator mr-2"></i>Perhitungan Biaya
                </h5>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600">Biaya Sewa ({{ $peminjaman->duration }} hari × Rp {{ number_format($peminjaman->alatMotor->daily_rate, 0, ',', '.') }})</span>
                        <span class="font-medium">Rp {{ number_format($peminjaman->rental_cost, 0, ',', '.') }}</span>
                    </div>
                    @if($peminjaman->late_days > 0)
                        <div class="flex justify-between items-center py-2 border-b border-red-200">
                            <span class="text-red-600">Denda ({{ $peminjaman->late_days }} hari × Rp {{ number_format($peminjaman->alatMotor->late_fee_per_day, 0, ',', '.') }})</span>
                            <span class="font-medium text-red-600">Rp {{ number_format($peminjaman->late_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center py-3">
                        <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                        <span class="text-xl font-bold text-purple-600">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Notes -->
            @if($peminjaman->notes)
                <div class="bg-blue-50 rounded-xl p-6 mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-sticky-note mr-2"></i>Catatan
                    </h5>
                    <p class="text-gray-600">{{ $peminjaman->notes }}</p>
                </div>
            @endif
            
            <!-- Timeline -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <h5 class="text-lg font-semibold text-white">Timeline Aktivitas</h5>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Created -->
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-plus text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Peminjaman dibuat</p>
                                <p class="text-xs text-gray-500">{{ $peminjaman->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <!-- Approved -->
                        @if($peminjaman->approved_at)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Disetujui oleh {{ $peminjaman->approvedBy->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $peminjaman->approved_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Borrowed -->
                        @if($peminjaman->borrowed_at)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-handshake text-purple-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Alat dipinjam</p>
                                    <p class="text-xs text-gray-500">{{ $peminjaman->borrowed_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Returned -->
                        @if($peminjaman->returned_at)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-undo text-gray-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Alat dikembalikan</p>
                                    <p class="text-xs text-gray-500">{{ $peminjaman->returned_at->format('d M Y H:i') }}</p>
                                    @if($peminjaman->late_days > 0)
                                        <p class="text-xs text-red-500 mt-1">Terlambat {{ $peminjaman->late_days }} hari</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Detail Alat Motor')
@section('page-title', 'Detail Alat Motor')
@section('page-description', 'Informasi lengkap alat motor')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Detail Alat Motor</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.alat-motors.edit', $alatMotor) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.alat-motors.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Tool Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Image Section -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden mb-4">
                        @if($alatMotor->image)
                            <img src="{{ asset('storage/' . $alatMotor->image) }}" alt="{{ $alatMotor->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-tools text-gray-400 text-6xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="text-center">
                        <h4 class="text-xl font-bold text-gray-800">{{ $alatMotor->name }}</h4>
                        <p class="text-sm text-gray-500">Kode: {{ $alatMotor->code }}</p>
                    </div>
                </div>
                
                <!-- Details Section -->
                <div class="space-y-4">
                    <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Status</span>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                @if($alatMotor->status == 'available') bg-green-100 text-green-800
                                @elseif($alatMotor->status == 'maintenance') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($alatMotor->status) }}
                            </span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Total Stok:</span>
                                <span class="font-semibold">{{ $alatMotor->stock }} unit</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Tersedia:</span>
                                <span class="font-semibold text-green-600">{{ $alatMotor->available }} unit</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Dipinjam:</span>
                                <span class="font-semibold text-orange-600">{{ $alatMotor->stock - $alatMotor->available }} unit</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6">
                        <h5 class="text-sm font-semibold text-gray-800 mb-3">Informasi Harga</h5>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Harga Sewa/Hari:</span>
                                <span class="font-bold text-purple-600">Rp {{ number_format($alatMotor->daily_rate, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Denda/Hari:</span>
                                <span class="font-bold text-red-600">Rp {{ number_format($alatMotor->late_fee_per_day, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6">
                        <h5 class="text-sm font-semibold text-gray-800 mb-3">Kategori</h5>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-orange-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold">{{ $alatMotor->kategori->name }}</p>
                                <p class="text-xs text-gray-500">{{ $alatMotor->kategori->code }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            @if($alatMotor->description)
                <div class="bg-gray-50 rounded-xl p-6 mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h5>
                    <p class="text-gray-600">{{ $alatMotor->description }}</p>
                </div>
            @endif
            
            <!-- Recent Borrowings -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <div class="flex justify-between items-center">
                        <h5 class="text-lg font-semibold text-white">Peminjaman Terbaru</h5>
                        <a href="{{ route('admin.peminjamen.index', ['tool' => $alatMotor->id]) }}" class="text-blue-300 hover:text-blue-200 text-sm">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($alatMotor->peminjamen->count() > 0)
                        <div class="space-y-4">
                            @foreach($alatMotor->peminjamen->take(5) as $peminjaman)
                                <div class="border-l-4 border-blue-500 pl-4 py-2 hover:bg-gray-50 rounded-r-lg transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="flex items-center space-x-2">
                                                <p class="text-sm font-bold text-gray-900">{{ $peminjaman->code }}</p>
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                    @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                                                    @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                                                    @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ ucfirst($peminjaman->status) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ $peminjaman->user->name }}</p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $peminjaman->tanggal_pinjam->format('d M Y') }} - {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-green-600">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-handshake text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada peminjaman untuk alat ini</p>
                            <a href="{{ route('admin.peminjamen.create') }}?tool={{ $alatMotor->id }}" class="mt-4 inline-flex bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                <i class="fas fa-plus mr-2"></i>Buat Peminjaman
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

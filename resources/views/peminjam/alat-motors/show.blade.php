@extends('layouts.app')

@section('title', 'Detail Alat Motor')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm">
        <a href="{{ route('peminjam.alat-motors') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Alat
        </a>
    </nav>

    <!-- Tool Details -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Image Section -->
        <div class="relative h-64 bg-gray-200">
            @if($alatMotor->image)
                <img src="{{ Storage::url($alatMotor->image) }}" 
                     alt="{{ $alatMotor->name }}" 
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-tools text-gray-400 text-6xl"></i>
                </div>
            @endif
            
            <!-- Availability Badge -->
            <div class="absolute top-4 right-4">
                @if($alatMotor->available > 0)
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Tersedia ({{ $alatMotor->available }})
                    </span>
                @else
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                        <i class="fas fa-times-circle mr-1"></i>
                        Tidak Tersedia
                    </span>
                @endif
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column - Basic Info -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $alatMotor->name }}</h1>
                    <p class="text-lg text-gray-600 mb-4">Kode: {{ $alatMotor->code }}</p>
                    
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-tag w-5 text-blue-500 mr-3"></i>
                            <span class="text-gray-700">Kategori:</span>
                            <span class="ml-2 font-medium">{{ $alatMotor->kategori->name }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <i class="fas fa-box w-5 text-green-500 mr-3"></i>
                            <span class="text-gray-700">Stok Total:</span>
                            <span class="ml-2 font-medium">{{ $alatMotor->stock }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <i class="fas fa-check-circle w-5 text-green-500 mr-3"></i>
                            <span class="text-gray-700">Tersedia:</span>
                            <span class="ml-2 font-medium">{{ $alatMotor->available }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <i class="fas fa-money-bill-wave w-5 text-yellow-500 mr-3"></i>
                            <span class="text-gray-700">Harga Sewa/hari:</span>
                            <span class="ml-2 font-bold text-green-600">Rp {{ number_format($alatMotor->daily_rate, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <i class="fas fa-clock w-5 text-orange-500 mr-3"></i>
                            <span class="text-gray-700">Denda/hari:</span>
                            <span class="ml-2 font-medium">Rp {{ number_format($alatMotor->late_fee_per_day, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Description & Actions -->
                <div>
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $alatMotor->description }}</p>
                    </div>

                    <!-- User Borrowing Status -->
                    @if($userPeminjaman)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle text-yellow-600 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-yellow-800">Anda sedang meminjam alat ini</p>
                                    <p class="text-xs text-yellow-600 mt-1">
                                        Kode: {{ $userPeminjaman->code }} | 
                                        Status: {{ $userPeminjaman->status }}
                                    </p>
                                    @if($userPeminjaman->status === 'borrowed')
                                        <p class="text-xs text-yellow-600 mt-1">
                                            Harus dikembalikan: {{ $userPeminjaman->tanggal_kembali->format('d M Y') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        @if($alatMotor->available > 0 && !$userPeminjaman)
                            <a href="{{ route('peminjam.peminjamen.create') }}?tool_id={{ $alatMotor->id }}" 
                               class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-all duration-200 flex items-center justify-center">
                                <i class="fas fa-handshake mr-2"></i>
                                Ajukan Peminjaman
                            </a>
                        @elseif($userPeminjaman && $userPeminjaman->status === 'borrowed')
                            <a href="{{ route('peminjam.pengembalians.create', $userPeminjaman) }}" 
                               class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold py-3 px-4 rounded-lg transition-all duration-200 flex items-center justify-center">
                                <i class="fas fa-undo mr-2"></i>
                                Ajukan Pengembalian
                            </a>
                        @else
                            <button disabled 
                                    class="w-full bg-gray-300 text-gray-500 font-bold py-3 px-4 rounded-lg cursor-not-allowed flex items-center justify-center">
                                <i class="fas fa-ban mr-2"></i>
                                @if($alatMotor->available <= 0)
                                    Alat Tidak Tersedia
                                @else
                                    Sedang Dipinjam
                                @endif
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
        </div>
    </div>

</div>
@endsection

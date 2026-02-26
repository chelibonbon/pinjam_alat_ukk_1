@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')
@section('page-description', 'Informasi lengkap kategori alat motor')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Detail Kategori</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.kategoris.edit', $kategori) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.kategoris.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Category Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tag text-white text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-800">{{ $kategori->name }}</h4>
                            <p class="text-sm text-gray-500">Kode: {{ $kategori->code }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Alat</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $kategori->alatMotors->count() }}</p>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-teal-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tools text-white text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <h5 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h5>
                <p class="text-gray-600">{{ $kategori->description ?: 'Tidak ada deskripsi tersedia' }}</p>
            </div>
            
            <!-- Tools in Category -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <h5 class="text-lg font-semibold text-white">Alat Motor dalam Kategori</h5>
                </div>
                <div class="p-6">
                    @if($kategori->alatMotors->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($kategori->alatMotors as $alatMotor)
                                <div class="border rounded-lg p-4 hover:shadow-lg transition-shadow">
                                    <div class="flex items-center justify-between mb-3">
                                        <h6 class="font-semibold text-gray-800">{{ $alatMotor->name }}</h6>
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $alatMotor->code }}</span>
                                    </div>
                                    <div class="space-y-1 text-sm text-gray-600">
                                        <p>Stok: {{ $alatMotor->stock }} unit</p>
                                        <p>Tersedia: {{ $alatMotor->available }} unit</p>
                                        <p>Harga: Rp {{ number_format($alatMotor->daily_rate, 0, ',', '.') }}/hari</p>
                                    </div>
                                    <div class="mt-3">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            @if($alatMotor->status == 'available') bg-green-100 text-green-800
                                            @elseif($alatMotor->status == 'maintenance') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($alatMotor->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-tools text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada alat motor dalam kategori ini</p>
                            <a href="{{ route('admin.alat-motors.create') }}" class="mt-4 inline-flex bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                <i class="fas fa-plus mr-2"></i>Tambah Alat
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

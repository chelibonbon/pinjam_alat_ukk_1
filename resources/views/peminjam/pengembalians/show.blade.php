@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')
@section('page-description', 'Informasi lengkap pengembalian alat motor')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Detail Pengembalian</h2>
            <p class="text-sm text-gray-500">Kode: {{ $pengembalian->peminjaman->code }}</p>
        </div>
        <a href="{{ route('peminjam.pengembalians.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Status Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r @if($pengembalian->processed_by) from-green-500 to-green-600 @else from-yellow-500 to-yellow-600 @endif px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Status Pengembalian</h3>
                <div class="text-white">
                    @if($pengembalian->processed_by)
                        <i class="fas fa-check-circle mr-2"></i>Disetujui Admin
                    @else
                        <i class="fas fa-clock mr-2"></i>Menunggu Persetujuan
                    @endif
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Pengembalian</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Pengembalian:</span>
                            <span class="font-medium">{{ $pengembalian->tanggal_pengembalian->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Keterlambatan:</span>
                            <span class="font-medium @if($pengembalian->late_days > 0) text-red-600 @else text-green-600 @endif">
                                {{ $pengembalian->late_days }} hari
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Denda Keterlambatan:</span>
                            <span class="font-medium text-red-600">Rp {{ number_format($pengembalian->late_fee, 0, ',', '.') }}</span>
                        </div>
                        @if($pengembalian->processed_by)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Disetujui Oleh:</span>
                            <span class="font-medium">{{ $pengembalian->processedBy->name }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Ringkasan Pembayaran</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Sewa:</span>
                            <span class="font-medium">Rp {{ number_format($pengembalian->peminjaman->total_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Denda Keterlambatan:</span>
                            <span class="font-medium text-red-600">Rp {{ number_format($pengembalian->late_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold text-gray-800">Total Pembayaran:</span>
                                <span class="text-lg font-bold text-green-600">Rp {{ number_format($pengembalian->total_payment, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($pengembalian->notes)
            <div class="mt-6 pt-6 border-t">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Catatan</h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-700">{{ $pengembalian->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Peminjaman Details -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Detail Peminjaman</h3>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Detail Alat Motor</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Alat:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->alatMotor->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kode:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->alatMotor->code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Merek:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->alatMotor->brand }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kategori:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->alatMotor->kategori->name }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Waktu</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Pinjam:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Kembali:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->tanggal_kembali->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lama Pinjam:</span>
                            <span class="font-medium">{{ $pengembalian->peminjaman->tanggal_pinjam->diffInDays($pengembalian->peminjaman->tanggal_kembali) + 1 }} hari</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Sewa/Hari:</span>
                            <span class="font-medium">Rp {{ number_format($pengembalian->peminjaman->alatMotor->daily_rate, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    @if(!$pengembalian->processed_by)
    <div class="mt-6 bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-yellow-600 mr-3 text-xl"></i>
                <div>
                    <p class="text-sm text-yellow-800 font-medium">Menunggu Persetujuan Admin</p>
                    <p class="text-xs text-yellow-600 mt-1">Pengajuan pengembalian Anda sedang ditinjau oleh admin.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Pengembalian')
@section('page-title', 'Edit Pengembalian')
@section('page-description', 'Ubah informasi transaksi pengembalian')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Edit Pengembalian</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.pengembalians.update', $pengembalian) }}" class="p-6">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Perbaiki kesalahan:</strong>
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Peminjaman Info (Readonly) -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h5 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-info-circle mr-2"></i>Informasi Peminjaman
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
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-1"></i>Tanggal Pengembalian <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_pengembalian" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               value="{{ old('tanggal_pengembalian', $pengembalian->tanggal_pengembalian->format('Y-m-d')) }}">
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Cost Calculation -->
                    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-6">
                        <h5 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-calculator mr-2"></i>Perhitungan Biaya
                        </h5>
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Biaya Sewa:</span>
                                <span class="font-medium">Rp {{ number_format($pengembalian->peminjaman->total_cost, 0, ',', '.') }}</span>
                            </div>
                            @if($pengembalian->late_days > 0)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Hari Terlambat:</span>
                                    <span class="font-medium">{{ $pengembalian->late_days }} hari</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-red-600">Denda Keterlambatan:</span>
                                    <span class="font-medium text-red-600">Rp {{ number_format($pengembalian->late_fee, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="border-t pt-3 flex justify-between">
                                <span class="font-semibold text-gray-800">Total Pembayaran:</span>
                                <span class="font-bold text-green-600 text-lg">Rp {{ number_format($pengembalian->peminjaman->total_cost + $pengembalian->late_fee, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-1"></i>Catatan
                        </label>
                        <textarea name="notes" rows="4" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none"
                                  placeholder="Catatan tambahan tentang pengembalian...">{{ old('notes', $pengembalian->notes) }}</textarea>
                    </div>
                    
                    <!-- Warning -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-blue-800">Informasi</p>
                                <p class="text-xs text-blue-700">Mengubah tanggal pengembalian akan mempengaruhi perhitungan denda keterlambatan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.pengembalians.show', $pengembalian) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-medium py-2 px-6 rounded-lg transition-all duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// No dynamic calculation needed - simplified return process
</script>
@endsection

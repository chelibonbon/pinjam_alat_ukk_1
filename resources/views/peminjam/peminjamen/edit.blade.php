@extends('layouts.app')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')
@section('page-description', 'Perbarui data peminjaman alat motor')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Edit Peminjaman</h2>
            <p class="text-sm text-gray-500">Kode: {{ $peminjaman->code }}</p>
        </div>
        <a href="{{ route('peminjam.peminjamen.show', $peminjaman) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <h3 class="text-lg font-semibold text-white">Form Edit Peminjaman</h3>
    </div>
    
    <div class="p-6">
        <form method="POST" action="{{ route('peminjam.peminjamen.update', $peminjaman) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Informasi Alat Motor -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Informasi Alat Motor</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alat</label>
                        <input type="text" value="{{ $peminjaman->alatMotor->name }}" readonly 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Alat</label>
                        <input type="text" value="{{ $peminjaman->alatMotor->code }}" readonly 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Merek</label>
                        <input type="text" value="{{ $peminjaman->alatMotor->brand }}" readonly 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Sewa/Hari</label>
                        <input type="text" value="Rp {{ number_format($peminjaman->alatMotor->daily_rate, 0, ',', '.') }}" readonly 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                </div>
            </div>

            <!-- Tanggal Peminjaman -->
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Tanggal Peminjaman</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               onchange="calculateTotal()">
                        @error('tanggal_pinjam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali->format('Y-m-d') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               onchange="calculateTotal()">
                        @error('tanggal_kembali')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Perhitungan Biaya -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Perhitungan Biaya</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lama Pinjam</label>
                        <input type="text" id="lama_pinjam" readonly 
                               value="{{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) + 1 }} hari"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-blue-100 text-blue-800 font-medium">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Biaya</label>
                        <input type="text" id="total_cost" name="total_cost" readonly 
                               value="{{ $peminjaman->total_cost }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-blue-100 text-blue-800 font-bold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga/Hari</label>
                        <input type="text" id="daily_rate" readonly 
                               value="{{ $peminjaman->alatMotor->daily_rate }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <textarea name="notes" id="notes" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Tambahkan catatan atau keperluan peminjaman...">{{ old('notes', $peminjaman->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Informasi Status -->
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                    <div>
                        <p class="text-sm text-yellow-800">
                            <strong>Status:</strong> {{ ucfirst($peminjaman->status) }}
                        </p>
                        <p class="text-xs text-yellow-600 mt-1">
                            Anda hanya dapat mengedit peminjaman yang masih berstatus "Pending"
                        </p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('peminjam.peminjamen.show', $peminjaman) }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function calculateTotal() {
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    const dailyRate = parseFloat(document.getElementById('daily_rate').value);
    
    if (tanggalPinjam && tanggalKembali && dailyRate) {
        const pinjam = new Date(tanggalPinjam);
        const kembali = new Date(tanggalKembali);
        
        if (kembali >= pinjam) {
            const days = Math.ceil((kembali - pinjam) / (1000 * 60 * 60 * 24)) + 1;
            const total = days * dailyRate;
            
            document.getElementById('lama_pinjam').value = days + ' hari';
            document.getElementById('total_cost').value = total;
        } else {
            document.getElementById('lama_pinjam').value = 'Invalid date';
            document.getElementById('total_cost').value = '0';
        }
    }
}

// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_pinjam').setAttribute('min', today);
    document.getElementById('tanggal_kembali').setAttribute('min', today);
});
</script>
@endsection

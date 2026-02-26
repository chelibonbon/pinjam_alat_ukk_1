@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('page-title', 'Proses Pengembalian')
@section('page-description', 'Proses pengembalian alat motor yang dipinjam')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Proses Pengembalian</h3>
        </div>
        
        <form method="POST" action="{{ route('petugas.pengembalians.store') }}" class="p-6">
            @csrf
            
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
            
            @if($borrowedItems->count() === 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-600 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">Tidak Ada Peminjaman Aktif</p>
                            <p class="text-xs text-yellow-700">Tidak ada alat motor yang sedang dipinjam saat ini.</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-handshake mr-1"></i>Pilih Peminjaman <span class="text-red-500">*</span>
                        </label>
                        <select name="peminjaman_id" id="peminjamanSelect" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                            <option value="">Pilih Peminjaman</option>
                            @foreach($borrowedItems as $item)
                                <option value="{{ $item->id }}" 
                                        data-user="{{ $item->user->name }}"
                                        data-alat="{{ $item->alatMotor->name }}"
                                        data-code="{{ $item->code }}"
                                        data-tanggal-pinjam="{{ $item->tanggal_pinjam->format('Y-m-d') }}"
                                        data-tanggal-kembali="{{ $item->tanggal_kembali->format('Y-m-d') }}"
                                        data-total-cost="{{ $item->total_cost }}"
                                        data-daily-rate="{{ $item->alatMotor->daily_rate }}"
                                        data-late-fee="{{ $item->alatMotor->late_fee_per_day }}">
                                    {{ $item->code }} - {{ $item->user->name }} - {{ $item->alatMotor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-1"></i>Tanggal Pengembalian <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_pengembalian" id="tanggalPengembalian" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                               value="{{ old('tanggal_pengembalian', now()->format('Y-m-d')) }}">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-1"></i>Catatan
                        </label>
                        <textarea name="notes" rows="4" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all resize-none"
                                  placeholder="Catatan tambahan tentang pengembalian...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Peminjaman Info Preview -->
                    <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-info-circle mr-2"></i>Informasi Peminjaman
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-500">Kode Peminjaman</p>
                                <p class="font-semibold text-gray-800" id="previewCode">-</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Peminjam</p>
                                <p class="font-semibold text-gray-800" id="previewUser">-</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Alat Motor</p>
                                <p class="font-semibold text-gray-800" id="previewAlat">-</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal Pinjam</p>
                                    <p class="font-semibold text-gray-800" id="previewTanggalPinjam">-</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal Kembali</p>
                                    <p class="font-semibold text-gray-800" id="previewTanggalKembali">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cost Calculation -->
                    <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-calculator mr-2"></i>Perhitungan Biaya
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Biaya Sewa:</span>
                                <span class="font-medium" id="rentalCost">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Hari Terlambat:</span>
                                <span class="font-medium" id="lateDays">0 hari</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Denda Keterlambatan:</span>
                                <span class="font-medium text-red-600" id="lateFee">Rp 0</span>
                            </div>
                            <div class="border-t pt-3 flex justify-between">
                                <span class="font-semibold text-gray-800">Total Pembayaran:</span>
                                <span class="font-bold text-green-600 text-lg" id="totalPayment">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('petugas.pengembalians.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium py-2 px-6 rounded-lg transition-all duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Proses Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const peminjamanSelect = document.getElementById('peminjamanSelect');
    const tanggalPengembalian = document.getElementById('tanggalPengembalian');
    
    // Preview elements
    const previewCode = document.getElementById('previewCode');
    const previewUser = document.getElementById('previewUser');
    const previewAlat = document.getElementById('previewAlat');
    const previewTanggalPinjam = document.getElementById('previewTanggalPinjam');
    const previewTanggalKembali = document.getElementById('previewTanggalKembali');
    
    // Cost elements
    const rentalCost = document.getElementById('rentalCost');
    const lateDays = document.getElementById('lateDays');
    const lateFee = document.getElementById('lateFee');
    const totalPayment = document.getElementById('totalPayment');

    function calculateCosts() {
        const selectedOption = peminjamanSelect.options[peminjamanSelect.selectedIndex];
        
        if (!selectedOption.value) {
            // Reset all displays
            previewCode.textContent = '-';
            previewUser.textContent = '-';
            previewAlat.textContent = '-';
            previewTanggalPinjam.textContent = '-';
            previewTanggalKembali.textContent = '-';
            rentalCost.textContent = 'Rp 0';
            lateDays.textContent = '0 hari';
            lateFee.textContent = 'Rp 0';
            totalPayment.textContent = 'Rp 0';
            return;
        }
        
        // Update preview
        previewCode.textContent = selectedOption.dataset.code;
        previewUser.textContent = selectedOption.dataset.user;
        previewAlat.textContent = selectedOption.dataset.alat;
        previewTanggalPinjam.textContent = new Date(selectedOption.dataset.tanggalPinjam).toLocaleDateString('id-ID');
        previewTanggalKembali.textContent = new Date(selectedOption.dataset.tanggalKembali).toLocaleDateString('id-ID');
        
        // Calculate costs
        const rentalCostValue = parseFloat(selectedOption.dataset.totalCost) || 0;
        const tanggalKembali = new Date(selectedOption.dataset.tanggalKembali);
        const tanggalPengembalianDate = new Date(tanggalPengembalian.value);
        const lateFeePerDay = parseFloat(selectedOption.dataset.lateFee) || 0;
        
        let lateDaysCount = 0;
        let lateFeeValue = 0;
        
        if (tanggalPengembalianDate > tanggalKembali) {
            lateDaysCount = Math.floor((tanggalPengembalianDate - tanggalKembali) / (1000 * 60 * 60 * 24));
            lateFeeValue = lateDaysCount * lateFeePerDay;
        }
        
        const totalCostValue = rentalCostValue + lateFeeValue;
        
        // Update cost displays
        rentalCost.textContent = 'Rp ' + rentalCostValue.toLocaleString('id-ID');
        lateDays.textContent = lateDaysCount + ' hari';
        lateFee.textContent = 'Rp ' + lateFeeValue.toLocaleString('id-ID');
        totalPayment.textContent = 'Rp ' + totalCostValue.toLocaleString('id-ID');
    }

    peminjamanSelect.addEventListener('change', calculateCosts);
    tanggalPengembalian.addEventListener('change', calculateCosts);
    
    // Set minimum date to today
    tanggalPengembalian.min = new Date().toISOString().split('T')[0];
});
</script>
@endsection

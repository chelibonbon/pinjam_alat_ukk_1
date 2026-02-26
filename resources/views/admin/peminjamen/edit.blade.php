@extends('layouts.app')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')
@section('page-description', 'Ubah informasi transaksi peminjaman')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Edit Peminjaman</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.peminjamen.update', $peminjaman) }}" class="p-6">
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
            
            <!-- Status Warning -->
            @if(in_array($peminjaman->status, ['approved', 'borrowed', 'returned']))
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">Perhatian!</p>
                            <p class="text-xs text-yellow-700">Peminjaman ini sudah {{ $peminjaman->status }}. Beberapa field mungkin tidak dapat diubah.</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-1"></i>Peminjam <span class="text-red-500">*</span>
                        </label>
                        <select name="user_id" id="userSelect" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                @if(in_array($peminjaman->status, ['approved', 'borrowed', 'returned'])) disabled @endif>
                            <option value="">Pilih Peminjam</option>
                            @foreach(App\Models\User::where('role', 'peminjam')->get() as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $peminjaman->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tools mr-1"></i>Alat Motor <span class="text-red-500">*</span>
                        </label>
                        <select name="alat_motor_id" id="toolSelect" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                @if(in_array($peminjaman->status, ['approved', 'borrowed', 'returned'])) disabled @endif>
                            <option value="">Pilih Alat</option>
                            @foreach(App\Models\AlatMotor::all() as $alatMotor)
                                <option value="{{ $alatMotor->id }}" 
                                        data-price="{{ $alatMotor->daily_rate }}"
                                        data-name="{{ $alatMotor->name }}"
                                        data-available="{{ $alatMotor->available }}"
                                        {{ old('alat_motor_id', $peminjaman->alat_motor_id) == $alatMotor->id ? 'selected' : '' }}>
                                    {{ $alatMotor->name }} - {{ $alatMotor->code }} ({{ $alatMotor->available }} tersedia)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-1"></i>Tanggal Pinjam <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_pinjam" id="borrowDate" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->format('Y-m-d')) }}"
                               @if(in_array($peminjaman->status, ['borrowed', 'returned'])) disabled @endif>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-check mr-1"></i>Tanggal Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_kembali" id="returnDate" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali->format('Y-m-d')) }}"
                               @if(in_array($peminjaman->status, ['borrowed', 'returned'])) disabled @endif>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-1"></i>Catatan
                        </label>
                        <textarea name="notes" rows="4" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none">{{ old('notes', $peminjaman->notes) }}</textarea>
                    </div>
                    
                    <!-- Cost Calculation -->
                    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-800 mb-3">
                            <i class="fas fa-calculator mr-1"></i>Perhitungan Biaya
                        </h4>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Harga Sewa/Hari:</span>
                                <span class="font-medium" id="dailyRate">Rp {{ number_format($peminjaman->alatMotor->daily_rate, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Durasi Sewa:</span>
                                <span class="font-medium" id="duration">{{ $peminjaman->duration }} hari</span>
                            </div>
                            <div class="border-t pt-2 flex justify-between">
                                <span class="font-semibold">Total Biaya:</span>
                                <span class="font-bold text-orange-600" id="totalCost">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Current Status -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-800 mb-3">
                            <i class="fas fa-info-circle mr-1"></i>Status Saat Ini
                        </h4>
                        <div class="flex items-center space-x-3">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                                @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                                @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                            <span class="text-sm text-gray-500">
                                @if($peminjaman->status == 'pending')
                                    Menunggu persetujuan
                                @elseif($peminjaman->status == 'approved')
                                    Disetujui, menunggu pengambilan
                                @elseif($peminjaman->status == 'borrowed')
                                    Sedang dipinjam
                                @elseif($peminjaman->status == 'returned')
                                    Telah dikembalikan
                                @else
                                    Dibatalkan
                                @endif
                            </span>
                        </div>
                    </div>
                    
                    <!-- Timeline Info -->
                    @if($peminjaman->approved_at || $peminjaman->borrowed_at || $peminjaman->returned_at)
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-gray-800 mb-3">
                                <i class="fas fa-history mr-1"></i>Riwayat Aktivitas
                            </h4>
                            <div class="space-y-2 text-xs">
                                @if($peminjaman->approved_at)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Disetujui:</span>
                                        <span>{{ $peminjaman->approved_at->format('d M Y H:i') }}</span>
                                    </div>
                                @endif
                                @if($peminjaman->borrowed_at)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Diambil:</span>
                                        <span>{{ $peminjaman->borrowed_at->format('d M Y H:i') }}</span>
                                    </div>
                                @endif
                                @if($peminjaman->returned_at)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Dikembalikan:</span>
                                        <span>{{ $peminjaman->returned_at->format('d M Y H:i') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Summary Card -->
            <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-3">Ringkasan Peminjaman:</p>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Kode Peminjaman</p>
                            <p class="font-semibold">{{ $peminjaman->code }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Peminjam</p>
                            <p class="font-semibold" id="summaryUser">{{ $peminjaman->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Alat</p>
                            <p class="font-semibold" id="summaryTool">{{ $peminjaman->alatMotor->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Total Biaya</p>
                            <p class="font-semibold text-orange-600" id="summaryCost">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.peminjamen.show', $peminjaman) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                @if(!in_array($peminjaman->status, ['borrowed', 'returned']))
                    <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-medium py-2 px-6 rounded-lg transition-all duration-200 shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Peminjaman
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toolSelect = document.getElementById('toolSelect');
    const borrowDate = document.getElementById('borrowDate');
    const returnDate = document.getElementById('returnDate');
    
    // Preview elements
    const dailyRate = document.getElementById('dailyRate');
    const duration = document.getElementById('duration');
    const totalCost = document.getElementById('totalCost');
    const summaryUser = document.getElementById('summaryUser');
    const summaryTool = document.getElementById('summaryTool');
    const summaryCost = document.getElementById('summaryCost');

    function calculateCost() {
        const selectedTool = toolSelect.options[toolSelect.selectedIndex];
        const price = parseFloat(selectedTool.dataset.price) || {{ $peminjaman->alatMotor->daily_rate }};
        
        const borrow = new Date(borrowDate.value);
        const ret = new Date(returnDate.value);
        
        if (borrow && ret && ret >= borrow) {
            const days = Math.ceil((ret - borrow) / (1000 * 60 * 60 * 24)) + 1;
            const total = price * days;
            
            duration.textContent = days + ' hari';
            dailyRate.textContent = 'Rp ' + price.toLocaleString('id-ID');
            totalCost.textContent = 'Rp ' + total.toLocaleString('id-ID');
            summaryCost.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    function updateToolInfo() {
        const selectedTool = toolSelect.options[toolSelect.selectedIndex];
        const name = selectedTool.dataset.name || '{{ $peminjaman->alatMotor->name }}';
        summaryTool.textContent = name;
        calculateCost();
    }

    // Set minimum return date
    borrowDate.addEventListener('change', function() {
        returnDate.min = this.value;
        if (returnDate.value && returnDate.value < this.value) {
            returnDate.value = this.value;
        }
        calculateCost();
    });

    toolSelect.addEventListener('change', updateToolInfo);
    returnDate.addEventListener('change', calculateCost);
    
    // Initial calculation
    calculateCost();
});
</script>
@endsection

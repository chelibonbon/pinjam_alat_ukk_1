@extends('layouts.app')

@section('title', 'Edit Alat Motor')
@section('page-title', 'Edit Alat Motor')
@section('page-description', 'Ubah informasi alat motor')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Edit Alat Motor</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.alat-motors.update', $alatMotor) }}" enctype="multipart/form-data" class="p-6">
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
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tools mr-1"></i>Nama Alat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               value="{{ old('name', $alatMotor->name) }}">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-barcode mr-1"></i>Kode Alat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" required maxlength="20"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all uppercase"
                               value="{{ old('code', $alatMotor->code) }}">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tags mr-1"></i>Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="kategori_id" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                            <option value="">Pilih Kategori</option>
                            @foreach(App\Models\Kategori::all() as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $alatMotor->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->name }} - {{ $kategori->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-1"></i>Foto Alat
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-orange-500 transition-colors">
                            <input type="file" name="image" accept="image/*" class="hidden" id="imageInput">
                            <label for="imageInput" class="cursor-pointer">
                                @if($alatMotor->image)
                                    <img src="{{ asset('storage/' . $alatMotor->image) }}" alt="Current" class="h-32 mx-auto rounded-lg mb-3">
                                    <p class="text-sm text-gray-600">Klik untuk ganti foto</p>
                                @else
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-sm text-gray-600">Klik untuk upload foto</p>
                                @endif
                                <p class="text-xs text-gray-500">PNG, JPG, GIF (Max 2MB)</p>
                            </label>
                            <div id="imagePreview" class="mt-3 hidden">
                                <img src="" alt="Preview" class="h-32 mx-auto rounded-lg">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-1"></i>Deskripsi
                        </label>
                        <textarea name="description" rows="3" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none">{{ old('description', $alatMotor->description) }}</textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-boxes mr-1"></i>Stok <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock" required min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                   value="{{ old('stock', $alatMotor->stock) }}">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-check-circle mr-1"></i>Tersedia
                            </label>
                            <input type="number" name="available" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                   value="{{ old('available', $alatMotor->available) }}">
                            <p class="text-xs text-gray-500 mt-1">Jumlah yang bisa dipinjam</p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-money-bill-wave mr-1"></i>Harga Sewa/Hari <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" name="daily_rate" required min="0" step="1000"
                                   class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                   value="{{ old('daily_rate', $alatMotor->daily_rate) }}">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>Denda/Hari <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" name="late_fee_per_day" required min="0" step="1000"
                                   class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                   value="{{ old('late_fee_per_day', $alatMotor->late_fee_per_day) }}">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-toggle-on mr-1"></i>Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                            <option value="available" {{ old('status', $alatMotor->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="maintenance" {{ old('status', $alatMotor->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="unavailable" {{ old('status', $alatMotor->status) == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Current Borrowings Warning -->
            @if($alatMotor->peminjamen()->whereIn('status', ['approved', 'borrowed'])->count() > 0)
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">Perhatian!</p>
                            <p class="text-xs text-yellow-700">Alat ini sedang dipinjam ({{ $alatMotor->peminjamen()->whereIn('status', ['approved', 'borrowed'])->count() }} unit). Pastikan perubahan stok tidak mempengaruhi peminjaman yang sedang berjalan.</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Preview Card -->
            <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-3">Preview Alat Motor:</p>
                <div class="bg-white rounded-lg shadow overflow-hidden max-w-sm">
                    <div class="h-32 bg-gray-200 flex items-center justify-center">
                        @if($alatMotor->image)
                            <div id="previewImage" class="w-full h-full bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $alatMotor->image) }}')"></div>
                        @else
                            <div id="previewImage" class="w-full h-full bg-cover bg-center"></div>
                            <div id="previewPlaceholder" class="text-center">
                                <i class="fas fa-tools text-gray-400 text-3xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-800" id="previewName">{{ old('name', $alatMotor->name) }}</h4>
                        <p class="text-xs text-gray-500 mb-2" id="previewCode">{{ old('code', $alatMotor->code) }}</p>
                        <p class="text-sm text-gray-600 mb-3" id="previewDesc">{{ old('description', $alatMotor->description) ?: 'Deskripsi alat...' }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-medium text-green-600" id="previewRate">Rp {{ number_format(old('daily_rate', $alatMotor->daily_rate), 0, ',', '.') }}/hari</span>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full" id="previewStatus">{{ old('status', $alatMotor->status) == 'available' ? 'Tersedia' : ucfirst(old('status', $alatMotor->status)) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.alat-motors.show', $alatMotor) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-medium py-2 px-6 rounded-lg transition-all duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Alat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const codeInput = document.querySelector('input[name="code"]');
    const descInput = document.querySelector('textarea[name="description"]');
    const rateInput = document.querySelector('input[name="daily_rate"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const stockInput = document.querySelector('input[name="stock"]');
    const availableInput = document.querySelector('input[name="available"]');
    
    // Preview elements
    const previewName = document.getElementById('previewName');
    const previewCode = document.getElementById('previewCode');
    const previewDesc = document.getElementById('previewDesc');
    const previewStatus = document.getElementById('previewStatus');
    const previewRate = document.getElementById('previewRate');
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    // Update preview
    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || 'Nama Alat';
    });

    codeInput.addEventListener('input', function() {
        previewCode.textContent = this.value || 'KODE';
    });

    descInput.addEventListener('input', function() {
        previewDesc.textContent = this.value || 'Deskripsi alat...';
    });

    rateInput.addEventListener('input', function() {
        const rate = parseInt(this.value) || 0;
        previewRate.textContent = 'Rp ' + rate.toLocaleString('id-ID') + '/hari';
    });

    statusSelect.addEventListener('change', function() {
        const statusText = this.value === 'available' ? 'Tersedia' : 
                          this.value === 'maintenance' ? 'Maintenance' : 'Tidak Tersedia';
        previewStatus.textContent = statusText;
    });

    // Sync available with stock
    stockInput.addEventListener('input', function() {
        if (!availableInput.value) {
            availableInput.value = this.value;
        }
    });

    // Image preview
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.querySelector('img').src = e.target.result;
                imagePreview.classList.remove('hidden');
                previewImage.style.backgroundImage = `url(${e.target.result})`;
                previewPlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection

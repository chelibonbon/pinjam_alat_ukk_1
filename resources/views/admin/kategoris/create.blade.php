@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
@section('page-description', 'Form tambah kategori alat motor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Informasi Kategori</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.kategoris.store') }}" class="p-6">
            @csrf
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-1"></i>Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Contoh: Mesin, Body Parts, Tools"
                           value="{{ old('name') }}">
                    <p class="text-xs text-gray-500 mt-1">Nama kategori untuk mengelompokkan alat motor</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-barcode mr-1"></i>Kode Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code" required maxlength="10"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all uppercase"
                           placeholder="Contoh: MES, BDY, TLS"
                           value="{{ old('code') }}">
                    <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi kategori (maks 10 karakter)</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-1"></i>Deskripsi
                    </label>
                    <textarea name="description" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                              placeholder="Deskripsi lengkap tentang kategori ini...">{{ old('description') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Jelaskan jenis alat yang termasuk dalam kategori ini (opsional)</p>
                </div>
            </div>
            
            <!-- Preview Card -->
            <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-3">Preview Kategori:</p>
                <div class="bg-white rounded-lg shadow p-4 max-w-sm">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800" id="previewName">{{ old('name') ?: 'Nama Kategori' }}</h4>
                            <p class="text-xs text-gray-500" id="previewCode">{{ old('code') ?: 'KODE' }}</p>
                        </div>
                    </div>
                    @if(old('description'))
                        <p class="text-sm text-gray-600 mt-2" id="previewDesc">{{ old('description') }}</p>
                    @endif
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.kategoris.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-medium py-2 px-6 rounded-lg transition-all duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Simpan Kategori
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
    const previewName = document.getElementById('previewName');
    const previewCode = document.getElementById('previewCode');
    const previewDesc = document.getElementById('previewDesc');

    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || 'Nama Kategori';
    });

    codeInput.addEventListener('input', function() {
        previewCode.textContent = this.value || 'KODE';
    });

    descInput.addEventListener('input', function() {
        if (this.value) {
            previewDesc.textContent = this.value;
            previewDesc.style.display = 'block';
        } else {
            previewDesc.style.display = 'none';
        }
    });

    // Auto-generate code from name
    nameInput.addEventListener('blur', function() {
        if (!codeInput.value && this.value) {
            const words = this.value.split(' ');
            let code = '';
            words.forEach(word => {
                if (word.length > 0) {
                    code += word.charAt(0).toUpperCase();
                }
            });
            codeInput.value = code.substring(0, 3);
            previewCode.textContent = code;
        }
    });
});
</script>
@endsection

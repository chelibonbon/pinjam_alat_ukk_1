@extends('layouts.app')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Manajemen Kategori')
@section('page-description', 'Kelola kategori alat motor')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-semibold text-gray-800">Data Kategori</h2>
        <p class="text-sm text-gray-500">Total {{ $kategoris->count() }} kategori tersedia</p>
    </div>
    <a href="{{ route('admin.kategoris.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-lg transition-all duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Tambah Kategori
    </a>
</div>


<!-- Categories Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="categoriesGrid">
    @forelse($kategoris as $kategori)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover category-card" data-name="{{ strtolower($kategori->name) }}">
            <div class="h-32 bg-gradient-to-br from-blue-400 to-purple-600 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-tag text-white text-4xl mb-2"></i>
                    <h3 class="text-white font-bold text-lg">{{ $kategori->name }}</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $kategori->code }}</span>
                    <span class="text-xs text-blue-600 font-medium">{{ $kategori->alatMotors->count() }} alat</span>
                </div>
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $kategori->description ?: 'Tidak ada deskripsi' }}</p>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.kategoris.show', $kategori) }}" class="flex-1 text-center bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium py-2 px-3 rounded-lg transition-colors text-sm">
                        <i class="fas fa-eye mr-1"></i>Detail
                    </a>
                    <a href="{{ route('admin.kategoris.edit', $kategori) }}" class="flex-1 text-center bg-green-50 hover:bg-green-100 text-green-600 font-medium py-2 px-3 rounded-lg transition-colors text-sm">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    @if($kategori->alatMotors->count() == 0)
                        <form method="POST" action="{{ route('admin.kategoris.destroy', $kategori) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2 px-3 rounded-lg transition-colors text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    @else
                        <button class="bg-gray-50 text-gray-400 font-medium py-2 px-3 rounded-lg text-sm cursor-not-allowed" title="Tidak dapat dihapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-tags text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada kategori</h3>
            <p class="text-gray-500 mb-4">Mulai dengan menambahkan kategori pertama</p>
            <a href="{{ route('admin.kategoris.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>Tambah Kategori
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($kategoris->hasPages())
    <div class="mt-8">
        {{ $kategoris->links() }}
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryCards = document.querySelectorAll('.category-card');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        categoryCards.forEach(card => {
            const name = card.dataset.name;
            if (name.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>
@endsection

@extends('layouts.app')

@section('title', 'Available Tools')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Available Tools</h1>
    <p class="text-gray-600">Browse and request tools for borrowing</p>
</div>

<div class="mb-6">
    <div class="flex items-center space-x-4">
        <input type="text" id="search" placeholder="Search tools..." class="border rounded-lg px-3 py-2 flex-1">
        <select id="categoryFilter" class="border rounded-lg px-3 py-2">
            <option value="">All Categories</option>
            @foreach(App\Models\Kategori::all() as $kategori)
                <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
            @endforeach
        </select>
        <select id="sortBy" class="border rounded-lg px-3 py-2">
            <option value="name">Sort by Name</option>
            <option value="daily_rate">Sort by Price</option>
            <option value="available">Sort by Availability</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="toolsContainer">
    @forelse($alatMotors as $alatMotor)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow tool-card" 
             data-category="{{ $alatMotor->kategori_id }}" 
             data-name="{{ $alatMotor->name }}" 
             data-price="{{ $alatMotor->daily_rate }}"
             data-available="{{ $alatMotor->available }}">
            <div class="relative">
                @if($alatMotor->image)
                    <img src="{{ Storage::url($alatMotor->image) }}" alt="{{ $alatMotor->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-tools text-gray-400 text-4xl"></i>
                    </div>
                @endif
                <div class="absolute top-2 right-2">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        {{ $alatMotor->available }}/{{ $alatMotor->stock }}
                    </span>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="font-semibold text-lg mb-1">{{ $alatMotor->name }}</h3>
                <p class="text-sm text-gray-500 mb-2">{{ $alatMotor->code }}</p>
                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($alatMotor->description, 80) }}</p>
                
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        {{ $alatMotor->kategori->name }}
                    </span>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Daily Rate</p>
                        <p class="font-semibold text-green-600">Rp {{ number_format($alatMotor->daily_rate, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('peminjam.alat-motors.show', $alatMotor) }}" 
                       class="flex-1 text-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                        View Details
                    </a>
                    <a href="{{ route('peminjam.peminjamen.create') }}?tool_id={{ $alatMotor->id }}" 
                       class="flex-1 text-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Borrow
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-tools text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg">No tools available at the moment</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $alatMotors->links() }}
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const categoryFilter = document.getElementById('categoryFilter');
    const sortBy = document.getElementById('sortBy');
    const toolsContainer = document.getElementById('toolsContainer');
    const toolCards = toolsContainer.querySelectorAll('.tool-card');

    function filterTools() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        const sortValue = sortBy.value;

        let filteredTools = Array.from(toolCards).filter(card => {
            const name = card.dataset.name.toLowerCase();
            const category = card.dataset.category;
            
            const matchesSearch = name.includes(searchTerm);
            const matchesCategory = !selectedCategory || category === selectedCategory;
            
            return matchesSearch && matchesCategory;
        });

        // Sort
        filteredTools.sort((a, b) => {
            switch(sortValue) {
                case 'name':
                    return a.dataset.name.localeCompare(b.dataset.name);
                case 'daily_rate':
                    return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                case 'available':
                    return parseInt(b.dataset.available) - parseInt(a.dataset.available);
                default:
                    return 0;
            }
        });

        // Re-append in sorted order
        filteredTools.forEach(card => toolsContainer.appendChild(card));
    }

    searchInput.addEventListener('input', filterTools);
    categoryFilter.addEventListener('change', filterTools);
    sortBy.addEventListener('change', filterTools);
});
</script>
@endsection

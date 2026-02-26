@extends('layouts.app')

@section('title', 'Peminjam Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                <i class="fas fa-handshake text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Total Borrowings</p>
                <p class="text-2xl font-semibold">{{ $stats['total_peminjaman'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Active Borrowings</p>
                <p class="text-2xl font-semibold">{{ $stats['active_peminjaman'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Pending Requests</p>
                <p class="text-2xl font-semibold">{{ $stats['pending_peminjaman'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-500">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Completed</p>
                <p class="text-2xl font-semibold">{{ $stats['completed_peminjaman'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold">Recent Borrowings</h3>
            <a href="{{ route('peminjam.peminjamen.index') }}" class="text-blue-500 hover:text-blue-700 text-sm">
                View All
            </a>
        </div>
    </div>
    <div class="p-6">
        <div class="space-y-3">
            @forelse($recentPeminjaman as $peminjaman)
                <div class="flex items-center justify-between border-b pb-3">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <p class="text-sm font-medium text-gray-900">{{ $peminjaman->code }}</p>
                            <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                                @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                                @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500">{{ $peminjaman->alatMotor->name }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $peminjaman->tanggal_pinjam->format('d M Y') }} - {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</p>
                        @if($peminjaman->status == 'borrowed')
                            <form method="POST" action="{{ route('peminjam.peminjamen.return', $peminjaman) }}" class="mt-2">
                                @csrf
                                <button type="submit" class="text-xs bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded">
                                    Return
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center">No borrowings found</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('peminjam.alat-motors') }}" class="block w-full text-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-tools mr-2"></i>Browse Available Tools
            </a>
            <a href="{{ route('peminjam.peminjamen.create') }}" class="block w-full text-center bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-plus mr-2"></i>New Borrowing Request
            </a>
            <a href="{{ route('peminjam.peminjamen.index') }}" class="block w-full text-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-list mr-2"></i>My Borrowings
            </a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Account Information</h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Name:</span>
                <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Email:</span>
                <span class="text-sm font-medium">{{ auth()->user()->email }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Phone:</span>
                <span class="text-sm font-medium">{{ auth()->user()->phone ?? 'Not set' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Role:</span>
                <span class="text-sm font-medium">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

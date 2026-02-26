@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User')
@section('page-description', 'Informasi lengkap pengguna')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Detail User</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded-lg text-sm transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- User Profile -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Profile Picture -->
                <div class="text-center">
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white font-bold text-4xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800">{{ $user->name }}</h4>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <div class="mt-3">
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                            @if($user->role == 'admin') bg-purple-100 text-purple-800
                            @elseif($user->role == 'petugas') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="md:col-span-2 space-y-4">
                    <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                        <h5 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-user mr-2"></i>Informasi Pribadi
                        </h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Nama Lengkap</p>
                                <p class="font-medium text-gray-800">{{ $user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Email</p>
                                <p class="font-medium text-gray-800">{{ $user->email }}</p>
                            </div>
                            @if($user->phone)
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Nomor Telepon</p>
                                    <p class="font-medium text-gray-800">{{ $user->phone }}</p>
                                </div>
                            @endif
                            @if($user->address)
                                <div class="md:col-span-2">
                                    <p class="text-sm text-gray-500 mb-1">Alamat</p>
                                    <p class="font-medium text-gray-800">{{ $user->address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6">
                        <h5 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-chart-line mr-2"></i>Statistik Aktivitas
                        </h5>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-800">{{ $user->peminjamen->count() }}</p>
                                <p class="text-xs text-gray-500">Total Peminjaman</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-green-600">{{ $user->peminjamen()->where('status', 'returned')->count() }}</p>
                                <p class="text-xs text-gray-500">Selesai</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ $user->peminjamen()->whereIn('status', ['pending', 'approved', 'borrowed'])->count() }}</p>
                                <p class="text-xs text-gray-500">Aktif</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-orange-600">{{ $user->peminjamen()->where('status', 'pending')->count() }}</p>
                                <p class="text-xs text-gray-500">Pending</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Borrowings -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <div class="flex justify-between items-center">
                        <h5 class="text-lg font-semibold text-white">Peminjaman Terbaru</h5>
                        <a href="{{ route('admin.peminjamen.index', ['user' => $user->id]) }}" class="text-blue-300 hover:text-blue-200 text-sm">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($user->peminjamen->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->peminjamen->take(5) as $peminjaman)
                                <div class="border-l-4 border-blue-500 pl-4 py-2 hover:bg-gray-50 rounded-r-lg transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="flex items-center space-x-2">
                                                <p class="text-sm font-bold text-gray-900">{{ $peminjaman->code }}</p>
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                    @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($peminjaman->status == 'approved') bg-blue-100 text-blue-800
                                                    @elseif($peminjaman->status == 'borrowed') bg-green-100 text-green-800
                                                    @elseif($peminjaman->status == 'returned') bg-gray-100 text-gray-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ ucfirst($peminjaman->status) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ $peminjaman->alatMotor->name }}</p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $peminjaman->tanggal_pinjam->format('d M Y') }} - {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-green-600">Rp {{ number_format($peminjaman->total_cost, 0, ',', '.') }}</p>
                                            @if($peminjaman->status == 'pending')
                                                <div class="mt-2 space-x-1">
                                                    <form method="POST" action="{{ route('admin.peminjamen.approve', $peminjaman) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.peminjamen.reject', $peminjaman) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded">
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-handshake text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada peminjaman</p>
                            @if($user->role == 'peminjam')
                                <a href="{{ route('admin.peminjamen.create') }}?user={{ $user->id }}" class="mt-4 inline-flex bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                    <i class="fas fa-plus mr-2"></i>Buat Peminjaman
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Activity Logs -->
            <div class="mt-8 bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-800 px-6 py-4">
                    <div class="flex justify-between items-center">
                        <h5 class="text-lg font-semibold text-white">Aktivitas Terbaru</h5>
                        <a href="{{ route('admin.activity-logs', ['user' => $user->id]) }}" class="text-blue-300 hover:text-blue-200 text-sm">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($user->activityLogs->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->activityLogs->take(5) as $log)
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <p class="text-sm font-medium text-gray-900">{{ $log->action }}</p>
                                            <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ $log->module }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">{{ $log->description }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            <i class="fas fa-clock mr-1"></i>{{ $log->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-history text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada aktivitas</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

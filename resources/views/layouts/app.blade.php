<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Peminjaman Alat Motor')</title>
    
    <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icon.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-active {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .slide-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    @auth
        <div class="flex h-screen">
            <!-- Sidebar -->
            <div class="w-72 bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-2xl">
                <div class="w-72 bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-2xl">
    <div class="p-6 border-b border-gray-700">
        <div class="flex items-center space-x-3">
            
            <!-- Logo Image -->
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full 
                        flex items-center justify-center 
                        overflow-hidden">
                
                <img src="{{ asset('icon.png') }}" 
                     alt="Logo Motor" 
                     class="w-full h-full object-cover scale-110">
            </div>

            <!-- Title -->
            <div>
                <h1 class="text-xl font-bold">MotorRent</h1>
                <p class="text-xs text-gray-400">Sistem Peminjaman</p>
            </div>
        </div>
    </div>
</div>
                
                <nav class="mt-6 px-4">
                    @if(auth()->user()->isAdmin())
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                                <span>Dashboard</span>
                                @if(request()->routeIs('admin.dashboard'))
                                    <i class="fas fa-chevron-right ml-auto text-xs"></i>
                                @endif
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Data Master</p>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.users.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-users w-5 mr-3"></i>
                                <span>Manajemen User</span>
                            </a>
                            <a href="{{ route('admin.kategoris.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.kategoris.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-tags w-5 mr-3"></i>
                                <span>Kategori</span>
                            </a>
                            <a href="{{ route('admin.alat-motors.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.alat-motors.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-tools w-5 mr-3"></i>
                                <span>Alat Motor</span>
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Transaksi</p>
                            <a href="{{ route('admin.peminjamen.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.peminjamen.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-handshake w-5 mr-3"></i>
                                <span>Data Peminjaman</span>
                            </a>
                            <a href="{{ route('admin.pengembalians.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.pengembalians.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-undo w-5 mr-3"></i>
                                <span>Data Pengembalian</span>
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Laporan & Monitoring</p>
                            <a href="{{ route('admin.activity-logs') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.activity-logs') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-history w-5 mr-3"></i>
                                <span>Activity Logs</span>
                            </a>
                            <a href="{{ route('admin.reports') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.reports*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-file-pdf w-5 mr-3"></i>
                                <span>Laporan</span>
                            </a>
                        </div>
                    @elseif(auth()->user()->isPetugas())
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>
                            <a href="{{ route('petugas.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.dashboard') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                                <span>Dashboard</span>
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Transaksi</p>
                            <a href="{{ route('petugas.peminjamen.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.peminjamen.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-handshake w-5 mr-3"></i>
                                <span>Data Peminjaman</span>
                            </a>
                            <a href="{{ route('petugas.pengembalians.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.pengembalians.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-undo w-5 mr-3"></i>
                                <span>Pengembalian</span>
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Laporan</p>
                            <a href="{{ route('petugas.reports') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.reports*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-file-pdf w-5 mr-3"></i>
                                <span>Laporan</span>
                            </a>
                        </div>
                    @else
                        <div class="mb-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>
                            <a href="{{ route('peminjam.alat-motors') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.alat-motors*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-tools w-5 mr-3"></i>
                                <span>Daftar Alat</span>
                            </a>
                            <a href="{{ route('peminjam.peminjamen.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.peminjamen.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-handshake w-5 mr-3"></i>
                                <span>Peminjaman Saya</span>
                            </a>
                            <a href="{{ route('peminjam.pengembalians.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.pengembalians.*') ? 'sidebar-active' : '' }}">
                                <i class="fas fa-undo w-5 mr-3"></i>
                                <span>Pengembalian</span>
                            </a>
                        </div>
                    @endif
                </nav>
                
             
            </div>
            
            <!-- Main Content -->
            <div class="flex-1 overflow-auto">
                <!-- Header -->
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                                <p class="text-sm text-gray-500">@yield('page-description', 'Selamat datang di sistem peminjaman alat motor')</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                   
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                                    </div>
                                    <div class="relative">
                                        <button onclick="toggleUserMenu()" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                                                <span class="text-white text-sm font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                            </div>
                                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                        </button>
                                        
                                        <!-- Dropdown Menu -->
                                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                                            <div class="p-3 border-b border-gray-100">
                                                <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                                                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                            </div>
                                            <div class="py-2">
                                                
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                        <i class="fas fa-sign-out-alt w-4 mr-3"></i>
                                                        Logout
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                
                <!-- Page Content -->
                <main class="p-6">
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 slide-in">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 slide-in">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ session('error') }}
                            </div>
                        </div>
                    @endif
                    
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md mx-auto">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 slide-in">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 slide-in">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    @endauth
    
    <script>
        // Toggle user menu
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = event.target.closest('button[onclick="toggleUserMenu()"]');
            
            if (!menu.contains(event.target) && !button) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

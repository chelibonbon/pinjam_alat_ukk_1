@extends('layouts.app')

@section('title', 'Login - MotorRent')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-md w-full">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-8 py-6">
        <div class="text-center">
          <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full 
            flex items-center justify-center 
            mx-auto mb-4 overflow-hidden">
    
    <img src="{{ asset('icon.png') }}" 
         alt="Logo Motor" 
         class="w-full h-full object-cover scale-110">
</div>
            <h2 class="text-2xl font-bold text-white mb-2">Peminjaman Alat Motor</h2>
            <p class="text-blue-100">Silahkan login untuk masuk</p>
        </div>
    </div>
    
    <!-- Form -->
    <form method="POST" action="{{ route('login') }}" class="p-8">
        @csrf
        
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
        @endif
        
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-1"></i>Email Address
                </label>
                <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                       id="email" type="email" name="email" required autocomplete="email" 
                       placeholder="nama@email.com">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-lock mr-1"></i>Password
                </label>
                <div class="relative">
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all pr-10" 
                           id="password" type="password" name="password" required autocomplete="current-password" 
                           placeholder="Masukkan password">
                    <button type="button" id="togglePassword" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">
                    Remember me
                </label>
            </div>
            <a href="#" class="text-sm text-blue-600 hover:text-blue-500">
                Forgot password?
            </a>
        </div>
        
        <div class="mt-8">
            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-lg transition-all duration-200 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In
            </button>
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                    Daftar sekarang
                </a>
            </p>
        </div>
        
        <!-- Demo Accounts -->
        
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });

    // Auto-fill demo accounts

});
</script>
@endsection

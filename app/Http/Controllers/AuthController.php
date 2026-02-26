<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Tidak log aktivitas untuk login
            
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isPetugas()) {
                return redirect()->route('petugas.dashboard');
            } else {
                return redirect()->route('peminjam.alat-motors');
            }
        }

        // Cek apakah email terdaftar
        $userExists = \App\Models\User::where('email', $request->email)->first();
        
        if (!$userExists) {
            throw ValidationException::withMessages([
                'email' => 'Akun tidak terdaftar. Silakan daftar terlebih dahulu.',
            ]);
        }

        // Jika email ada tapi password salah
        throw ValidationException::withMessages([
            'password' => 'Password salah. Silakan periksa kembali password Anda.',
        ]);
    }

    public function logout(Request $request)
    {
        // Tidak log aktivitas untuk logout
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'role' => 'peminjam',
        ]);

        // Tidak log aktivitas untuk register

        Auth::login($user);

        return redirect()->route('peminjam.alat-motors');
    }
}

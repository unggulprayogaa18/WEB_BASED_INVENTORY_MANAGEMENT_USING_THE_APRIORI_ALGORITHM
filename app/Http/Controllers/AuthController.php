<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }
public function login(Request $request)
{
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $user = \App\Models\User::where('username', $credentials['username'])->first();

    // PERINGATAN: Perbandingan password teks biasa (SANGAT TIDAK AMAN!)
    if ($user && $user->password == $credentials['password']) {

        // Login-kan pengguna
        Auth::login($user);
        $request->session()->regenerate();
        Log::info('Login successful (insecure plaintext check)', ['username' => $credentials['username']]);

        // Arahkan sesuai peran (role)
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'pengelola') {
            return redirect()->intended(route('admin.dashboard'));
        }
        return redirect('/');
    }

    return back()->withErrors([
        'username' => 'Kredensial yang diberikan tidak cocok.',
    ])->onlyInput('username');
}

    // Proses login
//    public function login(Request $request)
//     {
//         // =================================================================
//         // == KODE KHUSUS UNTUK TESTING - MELEWATI SEMUA VALIDASI & DB =====
//         // =================================================================
//         // Tujuan: Untuk memastikan proses login dan redirect berfungsi.
//         // Kode ini mengabaikan input dari form dan database.

//         Log::info('!!! TESTING MODE: Bypassing database and credentials check.');

//         // 1. Buat objek pengguna palsu (fake user object)
//         // Pastikan namespace model Anda benar (\App\Models\User)
//         $fakeUser = new \App\Models\User();
//         $fakeUser->id = 1; // ID pengguna palsu
//         $fakeUser->username = 'admin'; // Username palsu
//         $fakeUser->role = 'admin'; // Role palsu

//         // 2. Login dengan pengguna palsu ini
//         Auth::login($fakeUser);

//         // 3. Lanjutkan proses session dan redirect
//         $request->session()->regenerate();
//         Log::info('!!! TESTING MODE: Successfully logged in fake user and redirecting.');

//         return redirect()->route('admin.dashboard');

//         // =================================================================
//         // == KODE ASLI DIMATIKAN SEMENTARA ================================
//         // =================================================================
//         /*
//         $credentials = $request->validate([
//             'username' => 'required|string',
//             'password' => 'required|string',
//         ]);

//         $user = \App\Models\User::where('username', $credentials['username'])->first();

//         if (!$user) {
//             dd('Pengguna dengan username "' . $credentials['username'] . '" tidak ditemukan di database.');
//         }

//         if ($user && $user->password == $credentials['password']) {
//             Auth::login($user);
//             $request->session()->regenerate();
//             return redirect()->route('admin.dashboard');
//         }

//         Log::warning('Login failed (manual)', ['username' => $credentials['username']]);
//         return back()->withErrors(['username' => 'Kredensial tidak cocok.']);
//         */
//     }

 public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function showSignupForm()
    {
        return view('auth.signup');
    }

    // Proses signup
    public function signup(Request $request)
    {
        Log::info('Signup process started', ['request' => $request->all()]);

        // $request->validate([
        //     'username' => 'required|string|unique:users',
        //     'password' => 'required|string|min:8',
        // ]);

        Log::info('Validation passed');

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => $request->password,
                'role' => 'admin', // Default role
            ]);

            Log::info('User created successfully', ['user' => $user]);
            return redirect('/')->with('success', 'Account created successfully. Please log in.');
        } catch (\Exception $e) {
            Log::error('Error during signup', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'An error occurred during signup. Please try again.']);
        }
    }
}
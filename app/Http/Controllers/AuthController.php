<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman Register
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('pelanggan.home');
        }
        return view('guest.register');
    }

    /**
     * Menampilkan halaman Login
     */
    public function showLogin()
    {
        // Jika sudah login, redirect sesuai role
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('pelanggan.home');
        }
        return view('guest.login');
    }

    /**
     * Menangani form Login
     * - Autentikasi via email & password dari database
     * - Redirect sesuai role (admin/pelanggan)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name . '! Login sebagai Admin berhasil.');
            }

            return redirect()->route('pelanggan.home')
                ->with('success', 'Selamat datang, ' . $user->name . '! Login sebagai Pelanggan berhasil.');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('alert', 'Email atau Password tidak cocok!');
    }

    /**
     * Menangani proses pendaftaran akun (POST /register)
     * Role otomatis: 'pelanggan'
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'name.required'         => 'Name wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal harus 6 karakter.',
            'password.confirmed'    => 'Confirm Password tidak cocok dengan Password.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'pelanggan', // otomatis role pelanggan
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran akun berhasil! Silakan login dengan akun Anda.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Tampilkan form Lupa Password
     */
    public function showForgotPassword()
    {
        return view('guest.forgot-password');
    }

    /**
     * Proses Reset Password (tanpa email token - langsung ganti password)
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.exists'          => 'Email tidak ditemukan dalam sistem.',
            'password.required'     => 'Password baru wajib diisi.',
            'password.min'          => 'Password minimal harus 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }

    /**
     * Tampilan Halaman Dashboard Admin
     */
    public function dashboard()
    {
        $totalPelanggan  = Pelanggan::count();
        $totalUser       = User::count();
        $recentPelanggan = Pelanggan::latest('pelanggan_id')->take(5)->get();

        return view('admin.dashboard', compact('totalPelanggan', 'totalUser', 'recentPelanggan'));
    }

    /**
     * Halaman Home Pelanggan (setelah login sebagai pelanggan)
     */
    public function pelangganHome()
    {
        return view('pelanggan.home');
    }
}

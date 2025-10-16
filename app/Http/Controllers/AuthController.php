<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role; // Tambahkan import ini
use App\Models\Siswa;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showSignupForm()
    {
        return view('auth.signup');
    }

    public function register(Request $request)
    {
        $validationRules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,siswa',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terms' => 'required|accepted',
        ];

        // Jika role siswa, validasi nama_lengkap harus ada di tabel siswa
        if ($request->role === 'siswa') {
            $validationRules['name'] = [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $siswa = \App\Models\Siswa::where('nama_lengkap', $value)->first();
                    if (!$siswa) {
                        $fail('Nama lengkap tidak ditemukan dalam data siswa. Silakan hubungi admin untuk mendaftarkan data siswa terlebih dahulu.');
                    }
                }
            ];
        }

        $request->validate($validationRules);

        // Cari role_id berdasarkan nama role
        $role = Role::where('name', $request->role)->first();

        if (!$role) {
            return back()->withErrors([
                'role' => 'Role tidak valid.'
            ]);
        }

        // Handle avatar upload
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '_' . $avatar->getClientOriginalName();
            $avatarPath = $avatar->storeAs('avatars', $avatarName, 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'status' => 'active',
            'avatar' => $avatarPath,
        ]);

        // Jika role siswa, update siswa_id di user dan user_id di siswa
        if ($request->role === 'siswa') {
            $siswa = \App\Models\Siswa::where('nama_lengkap', $request->name)->first();
            if ($siswa) {
                // Update user dengan siswa_id
                $user->update(['siswa_id' => $siswa->id]);
                
                // Update siswa dengan user_id
                $siswa->update(['user_id' => $user->id]);
            }
        }

        // Redirect kembali ke signup dengan pesan sukses
        return redirect()->route('signup')->with('success', 'Akun berhasil dibuat! Silakan login untuk melanjutkan.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            $user = Auth::user();
            switch ($user->role->name) {
                case 'admin':
                    return redirect()->intended('/admin/dashboard');
                case 'guru':
                    return redirect()->intended('/guru/dashboard');
                case 'ortu':
                    return redirect()->intended('/ortu/dashboard');
                case 'siswa':
                    return redirect()->intended('/siswa/dashboard');
                default:
                    return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

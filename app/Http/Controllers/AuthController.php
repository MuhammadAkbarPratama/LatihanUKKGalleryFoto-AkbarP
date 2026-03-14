<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   
    public function showLogin()
    {
        return view('auth.login');
    }

    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

           
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard')
                                 ->with('success', 'Selamat Datang Admin!');
            }

            return redirect()->intended('/galeri')
                             ->with('success', 'Berhasil Login!');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    
    public function showRegister()
    {
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        $request->validate([
            'username'     => 'required|unique:users,username|max:255',
            'password'     => 'required|min:6|confirmed',
            'email'        => 'required|email|unique:users,email',
            'nama_lengkap' => 'required|string|max:255',
            'alamat'       => 'required|string',
        ]);

        User::create([
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'email'        => $request->email,
            'nama_lengkap' => $request->nama_lengkap,
            'alamat'       => $request->alamat,
            'role'         => 'user', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login!');
    }

    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
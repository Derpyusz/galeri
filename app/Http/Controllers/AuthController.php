<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        $user = User::where('Email', $request->email)->first();
        
        if (!$user || !Hash::check($request->password, $user->Password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }
        
        Auth::login($user, $request->boolean('remember'));
        
        return redirect()->intended('/gallery');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,Username',
            'email' => 'required|string|email|max:255|unique:users,Email',
            'password' => 'required|string|min:8|confirmed',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            // simpan ke disk public supaya bisa diakses via /storage/...
            \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('avatars', $file, $filename);
            $avatarPath = 'storage/avatars/' . $filename;
        }

        $user = User::create([
            'Username' => $request->username,
            'Email' => $request->email,
            'Password' => Hash::make($request->password),
            'NamaLengkap' => $request->nama_lengkap,
            'Alamat' => $request->alamat,
            'Bio' => $request->bio,
            'Avatar' => $avatarPath,
        ]);
        
        Auth::login($user);
        
        return redirect('/gallery')->with('success', 'Registrasi berhasil!');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah logout.');
    }
}

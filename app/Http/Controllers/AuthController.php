<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        // dd($credentials);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/profile');
        } else {
            return back()->withErrors([
                'email' => 'Salah le',
            ])->onlyInput('email');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');

    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', ['user' => $user]);
    }


    public function updateProfile(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
    ], [
        'name.required' => 'Nama pengguna wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan pengguna lain.',
    ]);

    $user = Auth::user();

    $user->name = $request->name;
    $user->email = $request->email;

    $user->save();

    return redirect('/profile')->with(
        'success',
        'Profil berhasil diperbarui!'
    );
}

}

<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Login manual, tanpa Breeze/Jetstream
class AuthController extends Controller
{
    public function form() { return view('admin.login'); }

    public function login(Request $request)
    {
        $data = $request->validate(
            ['username' => 'required|string', 'password' => 'required|string'],
            ['required' => ':attribute wajib diisi.']
        );
        // Boleh memakai username atau email
        $kolom = str_contains($data['username'], '@') ? 'email' : 'username';

        if (! Auth::attempt([$kolom => $data['username'], 'password' => $data['password']])) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda sudah logout.');
    }
}

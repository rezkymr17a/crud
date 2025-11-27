<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('konten.index');
        }

        return back()->with('error', 'Email atau password salah');
}

 // ====== LOGOUT ======
 public function logout()
 {
     Auth::logout();
     return redirect()->route('login')->with('success', 'Berhasil logout');
 }

 // ====== REGISTER ======
 public function showRegister()
 {
     return view('auth.register');
 }

 public function register(Request $request)
 {
     $request->validate([
         'name'     => 'required',
         'email'    => 'required|email|unique:users',
         'password' => 'required',
     ]);

     // simpan user baru
     User::create([
         'name' => $request->name,
         'email' => $request->email,
         'password' => Hash::make($request->password)
     ]);

     return redirect()->route('login')->with('success', 'Registrasi berhasil, silahkan login!');
 }

}
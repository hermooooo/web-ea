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
        $adatok = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($adatok)) {
            $request->session()->regenerate();
            return redirect()->route('fooldal');
        }

        return back()->withErrors([
            'email' => 'Hibás e-mail cím vagy jelszó.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $adatok = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'A név megadása kötelező.',
            'email.unique' => 'Ez az e-mail cím már regisztrálva van.',
            'password.min' => 'A jelszó legalább 6 karakter legyen.',
            'password.confirmed' => 'A két jelszó nem egyezik.',
        ]);

        $user = User::create([
            'name' => $adatok['name'],
            'email' => $adatok['email'],
            'password' => Hash::make($adatok['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('fooldal');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('fooldal');
    }
}

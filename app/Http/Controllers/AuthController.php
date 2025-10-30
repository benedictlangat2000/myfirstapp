<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🟢 Show signup page
    public function showSignup()
    {
        return view('auth.signup');
    }

    // 🟢 Handle user signup
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/login')->with('success', 'Welcome, ' . $user->name . '! Login to play play 🎮');
    }

    // 🟡 Show login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // 🟡 Handle user login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'You’re in! Let’s play 🎉');
        }

        return back()->withErrors([
            'email' => 'Invalid login details. Try again!',
        ])->onlyInput('email');
    }

    // 🔴 Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out 👋');
    }
}

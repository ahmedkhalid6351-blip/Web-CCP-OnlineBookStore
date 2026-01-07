<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // 1️⃣ Hardcoded admin
        if ($email === 'Admin@gmail.com' && $password === '123456') {
            session(['user_email' => $email, 'role' => 'admin']);
            return redirect()->route('books.index')->with('success', 'Logged in as Admin');
        }

        // 2️⃣ Normal user
        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();
            session(['role' => 'user']); // normal user
            return redirect()->route('books.index')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    // Logout for both admin & user
    public function logout(Request $request)
    {
        Auth::logout();          // normal user
        $request->session()->flush(); // admin
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}

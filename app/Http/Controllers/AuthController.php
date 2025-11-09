<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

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

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:mongodb.users,username|min:3|max:30',
            'email' => 'required|email|unique:mongodb.users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profile' => [
                'full_name' => '',
                'bio' => '',
                'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $validated['username'],
                'website' => '',
                'location' => '',
            ],
            'stats' => [
                'posts_count' => 0,
                'followers_count' => 0,
                'following_count' => 0,
            ],
            'following_ids' => [],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($validated, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid credentials',
            ])->withInput();
        }

        return redirect()->route('dashboard')->with('success', 'Welcome back!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\CustomUser;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'user_login' => 'required|string',
            'password' => 'required|min:6',
        ]);

        // echo "<pre>";
        // print_r($credentials['user_login']);
        // print_r($credentials['password']);
        // echo "</pre>";
        // return redirect()->intended('/dashboard');
        // exit;

        // Attempt login using custom username field
        if (Auth::attempt(['user_login' => $credentials['user_login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'user_login' => 'The provided credentials do not match our records.',
        ])->onlyInput('user_login');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * Show dashboard after login
     */
    public function dashboard()
    {
        return view('dashboard');
    }
}

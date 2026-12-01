<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    /**
     * Show the login form or redirect authenticated users to their dashboard.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'admin' => Route::has('admin.dashboard') ? redirect()->route('admin.dashboard') : redirect()->route('homepage'),
                'school' => Route::has('school.dashboard') ? redirect()->route('school.dashboard') : redirect()->route('homepage'),
                'parent' => Route::has('parent.dashboard') ? redirect()->route('parent.dashboard') : redirect()->route('homepage'),
                default => redirect()->route('homepage'),
            };
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $target = match (Auth::user()->role) {
                'admin' => route('admin.dashboard'),
                'school' => route('school.dashboard'),
                'parent' => route('parent.dashboard'),
                default => route('homepage'),
            };

            return redirect()->intended($target)->with('success', 'Welcome back! You are now logged in.');
        }

        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('homepage');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private const HOME = [
        'admin' => '/admin',
        'bursar' => '/finance',
        'teacher' => '/teacher',
        'parent' => '/parent',
        'student' => '/student',
    ];

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->status && $user->status !== 'active') {
            Auth::logout();

            return back()->withErrors(['email' => 'This account is suspended.']);
        }

        return redirect()->intended($this->homeFor($user->role));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function locale(string $locale, Request $request)
    {
        if (in_array($locale, ['en', 'sw'], true)) {
            $request->session()->put('locale', $locale);
        }

        return back();
    }

    private function homeFor(?string $role): string
    {
        return self::HOME[$role] ?? '/';
    }
}

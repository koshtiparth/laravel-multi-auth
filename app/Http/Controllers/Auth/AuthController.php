<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $creds = $request->only('email','password');

        $user = \App\Models\User::where('email', $request->email)->first();
        if (! $user) {
            return back()->withErrors(['email'=>'Invalid credentials']);
        }

        if (! $user->email_verified_at) {
            return back()->withErrors(['email'=>'Please verify your email before logging in']);
        }

        if (Auth::attempt($creds, true)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    }
}

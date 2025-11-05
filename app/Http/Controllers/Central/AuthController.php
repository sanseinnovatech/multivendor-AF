<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('central.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required','string'],
            'password' => ['required','string'],
        ]);

        $login = $request->input('login');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $ok = Auth::guard('central')->attempt(
            [$field => $login, 'password' => $request->input('password')],
            $request->boolean('remember')
        );

        if (! $ok) {
            return back()->withErrors(['login' => 'Kredensial salah'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('central.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('central')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('central.login');
    }
}

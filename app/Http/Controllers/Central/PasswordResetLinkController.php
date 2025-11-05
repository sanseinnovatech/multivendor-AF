<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
    // GET /central/forgot-password
    public function create()
    {
        // return view('central.auth.forgot-password'); // kalau ada view
        return response('Forgot password form (central)', 200);
    }

    // POST /central/forgot-password
    public function store(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('centrals')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
}

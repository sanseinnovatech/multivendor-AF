<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request)
    {
        return view('auth.login', [
            'vendor'     => $request->route('vendor'),
            'last_login' => null,
            'error'      => null,
        ]);
    }

    public function store(Request $request)
    {
        $vendor   = $request->route('vendor');
        $login    = $request->input('login') ?? $request->input('email') ?? $request->input('username');
        $password = $request->input('password');

        // Validasi sederhana (balikkan 200 supaya view tetap tampil)
        if (!$login || !$password) {
            return response()->view('auth.login', [
                'vendor'     => $vendor,
                'last_login' => (string) $login,
                'error'      => 'Isi email/username dan password.',
            ], 200);
        }

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Cek kolom approve jika ada
        $hasApprove = false;
        try {
            $hasApprove = DB::connection('tenant')->getSchemaBuilder()->hasColumn('users', 'approve');
        } catch (\Throwable $e) {
        }

        // Cari user di koneksi tenant
        $q = User::query()->where($field, $login);
        if ($hasApprove) $q->where('approve', 1);
        $user = $q->first();

        Log::info('[LOGIN_ATTEMPT]', ['vendor'=>$vendor, 'field'=>$field, 'login'=>$login, 'found'=> (bool) $user]);

        if (!$user) {
            return response()->view('auth.login', [
                'vendor'     => $vendor,
                'last_login' => (string) $login,
                'error'      => 'Akun tidak ditemukan / belum disetujui.',
            ], 200);
        }

        if (! Hash::check($password, $user->password)) {
            return response()->view('auth.login', [
                'vendor'     => $vendor,
                'last_login' => (string) $login,
                'error'      => 'Password salah.',
            ], 200);
        }

        // Login OK
        Auth::login($user, (bool) $request->boolean('remember'));
        $request->session()->regenerate();
        Log::info('[LOGIN_OK]', ['vendor'=>$vendor, 'user_id'=>$user->id]);

        // ⬇️ KUNCI: intended + fallback vendor-aware
        $fallback = $vendor
            ? route('tenant.dashboard', ['vendor' => $vendor])
            : route('central.dashboard');

        return redirect()->intended($fallback);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $vendor = $request->route('vendor');

        return $vendor
            ? redirect()->route('login', ['vendor' => $vendor])
            : redirect()->route('central.login');
    }
}

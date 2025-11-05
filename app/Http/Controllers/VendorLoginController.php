<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;

class VendorLoginController extends Controller
{
    public function index(Request $request)
    {
        $tenants = Tenant::where('is_active', true)
            ->orderBy('name')
            ->get(['code','name']);

        return view('auth.select-vendor', compact('tenants'));
    }

    public function redirectToVendor(Request $request)
    {
        $request->validate([
            'vendor' => ['required','string','exists:tenants,code'],
        ]);

        return redirect()->to(url($request->vendor.'/login'));
    }
}

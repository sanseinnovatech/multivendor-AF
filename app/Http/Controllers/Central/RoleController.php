<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {

        return view('central.roles.index');
    }

    public function create()
    {
        return view('central.roles.create');
    }

    public function store(Request $request)
    {
        return back()->with('success','(Demo) Simpan role central di sini.');
    }

    public function edit($id)
    {
        return view('central.roles.edit');
    }

    public function update(Request $request, $id)
    {
        return back()->with('success','(Demo) Update role central di sini.');
    }

    public function destroy($id)
    {
        return back()->with('success','(Demo) Hapus role central di sini.');
    }
}

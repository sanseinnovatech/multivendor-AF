<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\CentralUser; // model user pusat
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = CentralUser::orderBy('name')->paginate(15);
        return view('central.users.index', compact('users'));
    }

    public function create()
    {
        return view('central.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:100'],
            'username' => ['nullable','string','max:100','unique:users,username'],
            'email'    => ['required','email','max:150','unique:users,email'],
            'password' => ['required','string','min:6'],
        ]);

        $data['password'] = Hash::make($data['password']);
        CentralUser::create($data);

        return redirect()->route('central.users.index')->with('success','User central dibuat.');
    }

    public function edit(CentralUser $user)
    {
        return view('central.users.edit', compact('user'));
    }

    public function update(Request $request, CentralUser $user)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:100'],
            'username' => ['nullable','string','max:100',"unique:users,username,{$user->id}"],
            'email'    => ['required','email','max:150',"unique:users,email,{$user->id}"],
            'password' => ['nullable','string','min:6'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('central.users.index')->with('success','User central diperbarui.');
    }

    public function destroy(CentralUser $user)
    {
        $user->delete();
        return redirect()->route('central.users.index')->with('success','User central dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Interfaces\ApiInterface\AuthRepositoryInterface;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $authrepository;

    public function __construct(AuthRepositoryInterface $authrepository)
    {
        $this->authrepository = $authrepository;
    }

    public function Login(LoginRequest $request)
    {
        $data = $request->validated();
        
        $user = $this->authrepository->login($data['email']);
        
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username Atau Password Salah'
            ], 401);
        }

        if($user->approve == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda Belum Disetujui'
            ], 401);
        }

        if($user->approve == 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mohon Maaf Akun Anda Tidak Disetujui'
            ], 401);
        }

        $user->tokens()->delete();
        $token = $user->createToken('rahasia')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login Berhasil',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'role' => $user->role->role,
                'location_id' => $user->location->id,
                'location' => $user->location->name
                ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            "status" => "success",
            "message" => "Logout Success"
        ], 200);
    }
}

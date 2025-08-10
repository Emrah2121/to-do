<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
   public function register(RegisterRequest $request)
{
     $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

      return response()->json([
            'message' => 'Qeydiyyat uğurla tamamlandı',
            'token' => $token
        ], 201);

    }


    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (!auth()->attempt($credentials)) {
            return response()->json(['error' => 'Şifrə və ya email yanlışdır'], 401);
        }

        $token = auth()->user()->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Giriş edildi',
            'token' => $token
        ], 200);
    }

    public function logout(Request $request)
    {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Çıxış edildi']);
    }
}

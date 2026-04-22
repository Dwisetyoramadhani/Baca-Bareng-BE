<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validate = $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'password' => 'required|min:8'
            ]);

            $user = User::create([
                'name' => $validate['name'],
                'email' => $validate['email'],
                'role' => 'user',
                'password' => Hash::make($validate['password'])
            ]);

            $token = $user->createToken('auth')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'Register successfully',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function login(Request $request)
    {
        try {
            $validate = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            $user = User::where('email', $validate['email'])->first();
            if (!$user || !Hash::check($validate['password'], $user->password)) {
                return response()->json([
                    'message' => 'Invalid email or password'
                ]);
            }

            $token = $user->createToken('auth')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'message' => 'Login successfully',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function logout()
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unautorized'
                ]);
            }

            $user->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}

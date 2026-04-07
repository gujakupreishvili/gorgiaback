<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
        public function register(RegisterRequest $request)
        {
            $data = $request->validated();
            $user = User::create($data);

            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user
            ], 201);
        }

        public function login(LoginRequest $request)
        {
            $credentials = $request->validated();

            if (!auth()->attempt($credentials)) {
                return response()->json([
                    'message' => 'Invalid email or password'
                ], 401);
            }

            $user = auth()->user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'User logged in successfully',
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 200);
        }

        public function logout ()
        {
            auth()->user()->tokens()->delete();

            return response()->json([
                'message' => 'User logged out successfully'
            ], 200);
        }
}

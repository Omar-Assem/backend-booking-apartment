<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function register(Request $request)
    {
        $dataValidate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4',
            'role' => 'nullable|string|in:host,user',
        ]);

        $user = User::create([
            'name' => $dataValidate['name'],
            'email' => $dataValidate['email'],
            'password' => Hash::make($dataValidate['password']),
        ]);

        // Assign default role
        $user->assignRole($dataValidate['role'] ?? 'user');

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'message' => 'User registered successfully',
        ]);
    }
    public function login(Request $request)
    {
        $dataValidate = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::where('email', $dataValidate['email'])->first();

        if (!$user || !Hash::check($dataValidate['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email or password is incorrect',
            ], 401);
        }

        $token = $user->createToken($user->name)->token()->plainTextToken;

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'message' => 'User logged in successfully',
            'token' => $token,
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'user' => $request->user(),
            'message' => 'User profile retrieved successfully',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User logged out successfully',
        ]);
    }
}

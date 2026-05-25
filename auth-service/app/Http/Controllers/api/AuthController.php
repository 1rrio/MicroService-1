<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6',

            'role' => 'required|in:admin,seller,buyer',
        ]);

        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make($validated['password']),

            'role' => $validated['role'],
        ]);

        $token = Auth::guard('api')->login($user);

        return response()->json([

            'message' => 'Register berhasil',

            'user' => $user,

            'token' => $token,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([

            'email' => 'required|email',

            'password' => 'required',
        ]);

        if (!$token = Auth::guard('api')->attempt($credentials)) {

            throw ValidationException::withMessages([

                'email' => ['Email atau password salah'],
            ]);
        }

        return response()->json([

            'message' => 'Login berhasil',

            'user' => Auth::guard('api')->user(),

            'token' => $token,
        ]);
    }

    public function me()
    {
        return response()->json([

            'user' => Auth::guard('api')->user(),
        ]);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([

            'message' => 'Logout berhasil',
        ]);
    }


    public function verify()
    {
        return response()->json([
            'valid' => true,
            'user' => Auth::guard('api')->user(),
        ]);
    }
}
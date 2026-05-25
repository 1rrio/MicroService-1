<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VerifyToken
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $token = $request->bearerToken();

        if (!$token) {

            return response()->json([
                'error' => 'Token tidak ditemukan'
            ], 401);
        }

        try {

            $response = Http::withToken($token)
                ->get('http://127.0.0.1:8001/api/verify');

        } catch (\Exception $e) {

            return response()->json([
                'error' => 'Auth Service tidak dapat dihubungi'
            ], 503);
        }

        if (!$response->successful()) {

            return response()->json([
                'error' => 'Token tidak valid'
            ], 401);
        }

        $user = $response->json()['user'];

        if (!empty($roles) && !in_array($user['role'], $roles)) {

            return response()->json([
                'error' => 'Akses ditolak, role tidak sesuai'
            ], 403);
        }

        $request->merge([
            'auth_user' => $user
        ]);

        return $next($request);
    }
}
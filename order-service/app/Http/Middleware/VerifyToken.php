<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
// Import namespace JWTAuth dan Exception yang dibutuhkan
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

class VerifyToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string[] ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try { 
            // 1. Cek dan autentikasi token JWT
            $user = JWTAuth::parseToken()->authenticate(); 
        } catch (TokenExpiredException $e) { 
            return response()->json(['error' => 'Token kadaluarsa'], 401); 
        } catch (TokenInvalidException | JWTException $e) { 
            return response()->json(['error' => 'Token tidak valid'], 401); 
        } 

        // 2. Cek hak akses/role (jika parameter roles dikirim)
        if (!empty($roles) && !in_array($user->role, $roles)) {
            return response()->json(['error' => 'Akses ditolak'], 403); 
        }

        // 3. Simpan data user ke dalam request agar bisa dipakai di Controller
        $request->merge(['auth_user' => $user]); 

        return $next($request);
    }
}
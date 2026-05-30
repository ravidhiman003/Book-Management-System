<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class JwtMiddleware
{
    // Har protected route se pehle yeh middleware chalta hai
    public function handle(Request $request, Closure $next)
    {
        try {
            // Request ke Authorization header se token nikalo aur verify karo
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }

        } catch (TokenExpiredException $e) {
            // Token ki expire date nikal gayi
            return response()->json(['success' => false, 'message' => 'Token expired.'], 401);

        } catch (TokenInvalidException $e) {
            // Token galat hai ya tamper kiya gaya
            return response()->json(['success' => false, 'message' => 'Token is invalid.'], 401);

        } catch (JWTException $e) {
            // Token diya hi nahi gaya
            return response()->json(['success' => false, 'message' => 'Token not provided.'], 401);
        }

        // Sab sahi hai - aage jaao
        return $next($request);
    }
}

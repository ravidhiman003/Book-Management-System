<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // =====================================================
    // POST /api/auth/register
    // Naya user banata hai
    // =====================================================
    public function register(Request $request)
    {
        // Step 1: Validation - data sahi hai ya nahi check karo
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // email duplicate nahi honi chahiye
            'password' => 'required|string|min:6',
        ]);

        // Validation fail hua toh errors return karo
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Step 2: User database mein save karo
        // Password automatically hash hoga (User model mein 'hashed' cast laga hai)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        // Step 3: Success response bhejo
        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'user'    => $user,
        ], 201);
    }

    // =====================================================
    // POST /api/auth/login
    // Login karta hai aur JWT token deta hai
    // =====================================================
    public function login(Request $request)
    {
        // Step 1: Validation
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Step 2: Email aur password se token generate karo
        // auth('api')->attempt() - email/password check karta hai, sahi hone par token deta hai
        $token = auth('api')->attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        // Token nahi mila matlab wrong credentials
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Wrong email or password.',
            ], 401);
        }

        // Step 3: Token ke saath response bhejo
        return response()->json([
            'success'    => true,
            'token'      => $token,           // Yeh token Postman mein use karo
            'token_type' => 'bearer',
            'expires_in' => 60 * 60,          // 1 ghante mein expire hoga (seconds mein)
            'user'       => auth('api')->user(),
        ]);
    }

    // =====================================================
    // GET /api/auth/profile
    // Logged in user ki info deta hai (JWT token chahiye)
    // =====================================================
    public function profile()
    {
        // auth('api')->user() - token se current user nikalta hai
        return response()->json([
            'success' => true,
            'user'    => auth('api')->user(),
        ]);
    }

    // =====================================================
    // POST /api/auth/logout
    // Token invalidate karta hai
    // =====================================================
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}

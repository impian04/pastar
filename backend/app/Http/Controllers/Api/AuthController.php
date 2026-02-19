<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register new user
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'UserNama'     => 'required|string|max:255',
            'UserRole'     => 'required|in:Pembeli,Penjual',
            'UserEmail'    => 'required|email|max:255|unique:users,UserEmail',
            'UserPassword' => 'required|string|min:6',
            'UserNomorTelepon' => 'required|string|max:20',
            'UserGambar'   => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'UserNamaToko' => 'required_if:UserRole,Penjual|string|max:255',
            'UserAlamat'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $userData = [
            'UserNama'         => $request->UserNama,
            'UserNamaToko'     => $request->UserNamaToko,
            'UserRole'         => $request->UserRole,
            'UserSellerStatus' => $request->UserRole === 'Penjual' ? 'Aktif' : 'None',
            'UserEmail'        => $request->UserEmail,
            'UserPassword'     => Hash::make($request->UserPassword),
            'UserNomorTelepon' => $request->UserNomorTelepon,
            'UserAlamat'       => $request->UserAlamat,
        ];

        // Handle image upload
        if ($request->hasFile('UserGambar')) {
            $UserGambar = $request->file('UserGambar');
            $UserGambar->storeAs('public/users/', $UserGambar->hashName());
            $userData['UserGambar'] = $UserGambar->hashName();
        }

        $user = User::create($userData);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => new UserResource($user)
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'UserEmail' => 'required|email',
            'UserPassword' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('UserEmail', $request->UserEmail)->first();

        if (!$user || !Hash::check($request->UserPassword, $user->UserPassword)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 200);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ], 200);
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user())
        ], 200);
    }
}

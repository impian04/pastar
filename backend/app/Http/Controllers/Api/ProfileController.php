<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Get user profile
     */
    public function show(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user())
        ]);
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'UserNama' => 'required|string|max:255',
            'UserEmail' => 'required|email|max:255|unique:users,UserEmail,' . $user->id,
            'UserNomorTelepon' => 'required|string|max:20',
            'UserAlamat' => 'nullable|string',
            'UserGambar' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ];

        if ($user->UserRole === 'Penjual') {
            $rules['UserNamaToko'] = 'required|string|max:255';
            $rules['UserSellerStatus'] = 'required|in:Aktif,Nonaktif,None';
        }

        // Password optional
        if ($request->filled('UserPassword')) {
            $rules['UserPassword'] = 'string|min:6';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $updateData = [
            'UserNama' => $request->UserNama,
            'UserEmail' => $request->UserEmail,
            'UserNomorTelepon' => $request->UserNomorTelepon,
            'UserAlamat' => $request->UserAlamat,
        ];

        if ($user->UserRole === 'Penjual') {
            $updateData['UserNamaToko'] = $request->UserNamaToko;
            $updateData['UserSellerStatus'] = $request->UserSellerStatus;
        }

        // Update password only if filled
        if ($request->filled('UserPassword')) {
            $updateData['UserPassword'] = Hash::make($request->UserPassword);
        }

        // Update image if uploaded
        if ($request->hasFile('UserGambar')) {
            $UserGambar = $request->file('UserGambar');
            $UserGambar->storeAs('public/users', $UserGambar->hashName());

            // Delete old image
            if ($user->UserGambar) {
                Storage::delete('public/users/' . $user->UserGambar);
            }

            $updateData['UserGambar'] = $UserGambar->hashName();
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => new UserResource($user->fresh())
        ]);
    }

    /**
     * Toggle seller status (for penjual)
     */
    public function toggleSellerStatus(Request $request)
    {
        $user = $request->user();

        if ($user->UserRole !== 'Penjual') {
            return response()->json([
                'success' => false,
                'message' => 'Only sellers can toggle status'
            ], 403);
        }

        $newStatus = match($user->UserSellerStatus) {
            'Aktif' => 'Nonaktif',
            'Nonaktif' => 'Aktif',
            'None' => 'Aktif',
            default => 'Aktif'
        };

        $user->update(['UserSellerStatus' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => 'Seller status updated to: ' . $newStatus,
            'data' => new UserResource($user->fresh())
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->UserPassword)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 400);
        }

        $user->update([
            'UserPassword' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }
}

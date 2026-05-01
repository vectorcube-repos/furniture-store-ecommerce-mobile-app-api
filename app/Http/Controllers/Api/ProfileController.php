<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        try {
            $user = Auth::user();

            return response()->json([
                'status' => true,
                'message' => 'Profile fetched successfully.',
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Profile show failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to load profile. Please try again.',
            ], 500);
        }
    }

    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $user->update($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully.',
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Profile update failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update profile. Please try again.',
            ], 500);
        }
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $user->update(['password' => $request->validated('password')]);

            return response()->json([
                'status' => true,
                'message' => 'Password changed successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Profile password change failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to change password. Please try again.',
            ], 500);
        }
    }
}

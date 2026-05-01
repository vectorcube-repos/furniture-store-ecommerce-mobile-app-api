<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressStoreRequest;
use App\Http\Requests\AddressUpdateRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AddressController extends Controller
{
    public function index()
    {
        try {
            $addresses = Address::where('user_id', Auth::id())->get();

            return response()->json([
                'status' => true,
                'message' => 'Addresses fetched successfully.',
                'data' => [
                    'addresses' => AddressResource::collection($addresses),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Addresses index failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch addresses.',
            ], 500);
        }
    }

    public function show(Address $address)
    {
        try {
            if ($address->user_id !== Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized. This address does not belong to you.',
                ], 403);
            }

            return response()->json([
                'status' => true,
                'message' => 'Address fetched successfully.',
                'data' => new AddressResource($address),
            ]);
        } catch (\Exception $e) {
            Log::error('Address show failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch address.',
            ], 500);
        }
    }

    public function store(AddressStoreRequest $request)
    {
        try {
            $address = Address::create([
                'user_id' => Auth::id(),
                ...$request->validated(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Address created successfully.',
                'data' => new AddressResource($address),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Address store failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to create address.',
            ], 500);
        }
    }

    public function update(AddressUpdateRequest $request, Address $address)
    {
        try {
            if ($address->user_id !== Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized. This address does not belong to you.',
                ], 403);
            }

            $address->update($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Address updated successfully.',
                'data' => new AddressResource($address->fresh()),
            ]);
        } catch (\Exception $e) {
            Log::error('Address update failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to update address.',
            ], 500);
        }
    }
}

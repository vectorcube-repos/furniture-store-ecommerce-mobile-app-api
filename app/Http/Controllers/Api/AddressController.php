<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressStoreRequest;
use App\Http\Requests\AddressUpdateRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())->get();

        return response()->json([
            'status' => true,
            'message' => 'Addresses fetched successfully.',
            'data' => [
                'addresses' => AddressResource::collection($addresses),
            ],
        ]);
    }

    public function show(Address $address)
    {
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
    }

    public function store(AddressStoreRequest $request)
    {
        $address = Address::create([
            'user_id' => Auth::id(),
            ...$request->validated(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Address created successfully.',
            'data' => new AddressResource($address),
        ], 201);
    }

    public function update(AddressUpdateRequest $request, Address $address)
    {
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
    }
}

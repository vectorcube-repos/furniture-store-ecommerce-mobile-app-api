<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressStoreRequest;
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
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddFavoriteRequest;
use App\Http\Resources\Api\Products\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Auth::user()
            ->favoriteProducts()
            ->with('media')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Favorites fetched successfully.',
            'data' => [
                'products' => ProductResource::collection($products),
            ],
        ]);
    }

    public function store(AddFavoriteRequest $request): JsonResponse
    {
        $user = Auth::user();
        $productId = $request->validated('product_id');

        if ($user->favoriteProducts()->where('product_id', $productId)->exists()) {
            return response()->json([
                'status' => true,
                'message' => 'Product already in favorites.',
                'data' => [
                    'products' => ProductResource::collection($user->favoriteProducts()->with('media')->get()),
                ],
            ]);
        }

        $user->favoriteProducts()->attach($productId);

        return response()->json([
            'status' => true,
            'message' => 'Product added to favorites.',
            'data' => [
                'products' => ProductResource::collection($user->favoriteProducts()->with('media')->get()),
            ],
        ], 201);
    }

    public function destroy(Product $product): JsonResponse
    {
        $user = Auth::user();

        if (!$user->favoriteProducts()->where('product_id', $product->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Product not in favorites.',
            ], 404);
        }

        $user->favoriteProducts()->detach($product->id);

        return response()->json([
            'status' => true,
            'message' => 'Product removed from favorites.',
            'data' => [
                'products' => ProductResource::collection($user->favoriteProducts()->with('media')->get()),
            ],
        ]);
    }
}

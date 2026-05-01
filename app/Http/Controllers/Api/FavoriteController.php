<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddFavoriteRequest;
use App\Http\Resources\Api\Products\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    public function index(): JsonResponse
    {
        try {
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
        } catch (\Exception $e) {
            Log::error('Favorites index failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch favorites. Please try again.',
            ], 500);
        }
    }

    public function store(AddFavoriteRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $productId = $request->validated('product_id');

            if ($user->favoriteProducts()->where('product_id', $productId)->exists()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Product already in favorites.',
                ]);
            }

            $user->favoriteProducts()->attach($productId);
            $product = Product::find($productId);

            if (! $product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product added to favorites.',
                'data' => new ProductResource($product),
            ]);
        } catch (\Exception $e) {
            Log::error('Favorite store failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update favorites. Please try again.',
            ], 500);
        }
    }

    public function destroy(Product $product): JsonResponse
    {
        try {
            $user = Auth::user();

            if (! $user->favoriteProducts()->where('product_id', $product->id)->exists()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not in favorites.',
                ], 404);
            }

            $user->favoriteProducts()->detach($product->id);

            return response()->json([
                'status' => true,
                'message' => 'Product removed from favorites.',
            ]);
        } catch (\Exception $e) {
            Log::error('Favorite destroy failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update favorites. Please try again.',
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\BannerResource;
use App\Http\Resources\Api\Products\ProductResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function dashboard(Request $request) : JsonResponse
    {
        try {
            $categories = Category::active()->orderByName()->with('media')->get();
            $products = Product::active()->latest()->limit(10)->get();
            $banners = Banner::first();

            return response()->json([
                'status' => true,
                'message' => 'Dashboard fetched successfully',
                'data' => [
                    'categories' => CategoryResource::collection($categories),
                    'products' => ProductResource::collection($products),
                    'banner' => new BannerResource($banners),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

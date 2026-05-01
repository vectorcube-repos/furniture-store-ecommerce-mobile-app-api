<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\Api\Products\ProductResource;
use App\Http\Resources\BannerResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        try {
            $categories = Category::active()->orderByName()->with('media')->get();
            $products = Product::active()->latest()->limit(10)->get();
            $banners = Banner::first();

            $categoryProductsCount = Product::active()
                ->selectRaw('category_product.category_id, count(*) as total')
                ->join('category_product', 'products.id', '=', 'category_product.product_id')
                ->whereIn('category_product.category_id', $categories->pluck('id'))
                ->groupBy('category_product.category_id')
                ->pluck('total', 'category_id');

            return response()->json([
                'status' => true,
                'message' => 'Dashboard fetched successfully',
                'data' => [
                    'categories' => CategoryResource::collection($categories->map(function ($category) use ($categoryProductsCount) {
                        $category->products_count = $categoryProductsCount[$category->id] ?? 0;

                        return $category;
                    })),
                    'products' => ProductResource::collection($products),
                    'banner' => new BannerResource($banners),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard fetch failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch data',
            ], 500);
        }
    }
}

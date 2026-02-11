<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\BannerResource;
use App\Http\Resources\LatestProductsResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        try {
            $categories = Category::active()->orderByName()->get();
            $banners = Banner::active()->get();
            $products = Product::active()->latest()->limit(10)->get();

            return response()->json([
                'categories' => new CategoryResource($categories),
                'banners' => BannerResource::collection($banners),
                'products' => LatestProductsResource::collection($products),
            ],);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Server error'
                ],
                500
            );
        }
    }
}

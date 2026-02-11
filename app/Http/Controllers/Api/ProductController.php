<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;



use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\Api\Products\ProductResource;
use App\Http\Resources\Api\Products\SingleProductDetailsResource;
use App\Http\Resources\Api\Products\SingleProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getInitialProductsData(Request $request, ProductService $productService)
    {
        try {
            $products = $productService->getProducts($request);
            $categories = Category::active()->orderByName()->get();

            return response()->json([
                'categories' => new CategoryResource($categories),
                'products' => new ProductResource($products),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getProducts(Request $request, ProductService $productService)
    {
        try {
            $products = $productService->getProducts($request);
            return response()->json([
                'products' => new ProductResource($products),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getProduct(Product $product)
    {
        sleep(2);
        $product->load('categories:id,name', 'materials:id,name', 'colors:id,name', 'media');
        return response()->json([
            'status' => 'success',
            'product' => new SingleProductDetailsResource($product),
        ]);
    }
}

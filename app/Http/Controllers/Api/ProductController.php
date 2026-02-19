<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\Api\Colors\ColorResource;
use App\Http\Resources\Api\Materials\MaterialResource;
use App\Http\Resources\Api\Products\ProductResource;
use App\Http\Resources\Api\Products\SingleProductDetailsResource;
use App\Models\Category;
use App\Models\Color;
use App\Models\Material;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProducts(Request $request, ProductService $productService)
    {
        try {
            $products = $productService->getProducts($request);

            $data = [
                'status' => true,
                'products' => new ProductResource($products),
            ];

            if ($request->has('initial')) {
                $categories = Category::active()->orderByName()->get();
                $colors = Color::active()->orderByName()->get();
                $materials = Material::active()->orderByName()->get();

                $data['categories'] = new CategoryResource($categories);
                $data['colors'] = new ColorResource($colors);
                $data['materials'] = new MaterialResource($materials);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch products',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getProduct(Product $product)
    {
        $product->load('categories:id,name', 'materials:id,name', 'colors:id,name', 'media');

        return response()->json([
            'status' => 'success',
            'product' => new SingleProductDetailsResource($product),
        ]);
    }
}

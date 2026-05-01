<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Categories\CategoryResource;
use App\Http\Resources\Api\Colors\ColorResource;
use App\Http\Resources\Api\Materials\MaterialResource;
use App\Http\Resources\Api\Products\ProductDetailsResource;
use App\Http\Resources\Api\Products\ProductListResource;
use App\Models\Category;
use App\Models\Color;
use App\Models\Material;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function getProducts(Request $request, ProductService $productService)
    {
        try {
            $products = $productService->getProducts($request);

            $data = [
                'status' => true,
                'message' => 'Products fetched successfully',
                'data' => [
                    'products' => new ProductListResource($products),
                ],
            ];

            if ($request->has('initial')) {
                $categories = Category::active()->orderByName()->with('media')->get();
                $colors = Color::active()->orderByName()->get();
                $materials = Material::active()->orderByName()->get();

                $data['data']['categories'] = CategoryResource::collection($categories);
                $data['data']['colors'] = ColorResource::collection($colors);
                $data['data']['materials'] = MaterialResource::collection($materials);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Products fetch failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch products',
            ], 500);
        }
    }

    public function getProduct(Product $product)
    {
        try {
            $product->load('categories:id,name', 'materials:id,name', 'colors:id,name', 'media');

            return response()->json([
                'status' => true,
                'message' => 'Product fetched successfully',
                'data' => [
                    'product' => new ProductDetailsResource($product),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Product detail fetch failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch product',
            ], 500);
        }
    }

    public function getCategories()
    {
        try {
            $categories = Category::active()->orderByName()->with('media')->get();
            $categoryProductsCount = Product::active()
                ->selectRaw('category_product.category_id, count(*) as total')
                ->join('category_product', 'products.id', '=', 'category_product.product_id')
                ->whereIn('category_product.category_id', $categories->pluck('id'))
                ->groupBy('category_product.category_id')
                ->pluck('total', 'category_id');

            return response()->json([
                'status' => true,
                'message' => 'Categories fetched successfully',
                'data' => [
                    'categories' => CategoryResource::collection($categories->map(function ($category) use ($categoryProductsCount) {
                        $category->products_count = $categoryProductsCount[$category->id] ?? 0;

                        return $category;
                    })),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Categories fetch failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch categories',
            ], 500);
        }
    }
}

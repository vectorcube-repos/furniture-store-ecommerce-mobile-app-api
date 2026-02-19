<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductService
{

    public function getProducts(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10); // Default 10 items per page            
            $productsQuery = Product::query();

            $category = $request->input('category_id');
            if ($category) {
                $productsQuery->whereHas('categories', function ($query) use ($category) {
                    $query->where('category_id', $category);
                });
            }

            $search = $request->input('search');
            if ($search) {
                $productsQuery->where('name', 'like', '%' . $search . '%');
            }

            $sort = $request->input('sort', 'latest');
            if ($sort == 'latest') {
                $productsQuery->latest();
            } else if ($sort == 'oldest') {
                $productsQuery->oldest();
            } else if ($sort == 'price_low_high') {
                $productsQuery->orderBy('price', 'asc');
            } else if ($sort == 'price_high_low') {
                $productsQuery->orderBy('price', 'desc');
            }

            //materails filter array
            $materialId = $request->input('material_id');
            if ($materialId) {
                $productsQuery->whereHas('materials', function ($query) use ($materialId) {
                    $query->where('material_id', $materialId);
                });
            }

            //colors array
            $colorId = $request->input('color_id');
            if ($colorId) {
                $productsQuery->whereHas('colors', function ($query) use ($colorId) {
                    $query->where('color_id', $colorId);
                });
            }

            $products = $productsQuery->paginate($perPage);

            return $products;
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch products');
        }
    }
}

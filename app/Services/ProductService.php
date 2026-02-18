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
            $materials = $request->input('materials');
            if ($materials) {
                $productsQuery->whereHas('materials', function ($query) use ($materials) {
                    $query->whereIn('material_id', $materials);
                });
            }

            //colors array
            $colors = $request->input('colors');
            if ($colors) {
                $productsQuery->whereHas('colors', function ($query) use ($colors) {
                    $query->whereIn('color_id', $colors);
                });
            }

            $products = $productsQuery->paginate($perPage);

            return $products;
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch products');
        }
    }
}

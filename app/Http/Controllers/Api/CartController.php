<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartStoreRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        return CartResource::collection($cartItems);
    }

    public function add(CartStoreRequest $request)
    {
        //get price from product
        $product = Product::find($request->product_id);
        $request->merge([
            'unit_price' => $product->price
        ]);

        $cart = Cart::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'product_options' => $request->product_options
            ],
            [
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
                'subtotal' => $product->price * $request->quantity
            ]
        );

        return new CartResource($cart);
    }

    public function update(Request $request, Cart $cart)
    {
        $cart->quantity = $request->quantity;
        $cart->subtotal = $cart->unit_price * $request->quantity;
        $cart->save();

        return new CartResource($cart);
    }

    public function remove(Cart $cart)
    {
        $cart->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }
}

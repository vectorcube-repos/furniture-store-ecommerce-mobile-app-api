<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartStoreRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        try {
            return $this->cartResponse('Cart items fetched successfully.');
        } catch (\Exception $e) {
            Log::error('Cart index failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch cart. Please try again.',
            ], 500);
        }
    }

    private function cartResponse(string $message)
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $subtotal = $cartItems->sum('subtotal');
        $shippingFee = 9.90;
        $totalPrice = $subtotal + $shippingFee;

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => [
                'cart' => CartResource::collection($cartItems),
                'sub_total' => number_format(round($subtotal, 2), 2, '.', ''),
                'shipping_fee' => number_format($shippingFee, 2, '.', ''),
                'total_price' => number_format(round($totalPrice, 2), 2, '.', ''),
            ],
        ]);
    }

    public function store(CartStoreRequest $request)
    {
        try {
            $product = Product::find($request->product_id);
            if (! $product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found.',
                ], 404);
            }

            $request->merge([
                'unit_price' => $product->price,
            ]);

            $cart = Cart::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                ],
                [
                    'quantity' => $request->quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $request->quantity,
                ]
            );

            return new CartResource($cart);
        } catch (\Exception $e) {
            Log::error('Cart store failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update cart. Please try again.',
            ], 500);
        }
    }

    public function update(Request $request, Cart $cart)
    {
        if (! $request->has('quantity') || ! is_numeric($request->quantity) || $request->quantity < 1) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid quantity. Quantity must be at least 1.',
            ], 422);
        }

        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        try {
            $cart->quantity = $request->quantity;
            $cart->subtotal = $cart->unit_price * $request->quantity;
            $cart->save();

            return $this->cartResponse('Cart updated successfully.');
        } catch (\Exception $e) {
            Log::error('Cart update failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update cart. Please try again.',
            ], 500);
        }
    }

    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        try {
            $cart->delete();

            return $this->cartResponse('Item removed from cart.');
        } catch (\Exception $e) {
            Log::error('Cart remove failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to remove item from cart. Please try again.',
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\VerifyPaymentRequest;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class OrderController extends Controller
{
    private const SHIPPING_FEE = 9.90;

    public function index(): JsonResponse
    {
        try {
            $orders = Order::forUser(Auth::id())
                ->with(['items', 'payment', 'address'])
                ->latest()
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Orders fetched successfully.',
                'data' => [
                    'orders' => OrderResource::collection($orders),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Orders index failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch orders. Please try again.',
            ], 500);
        }
    }

    public function show(Order $order): JsonResponse
    {
        try {
            if ($order->user_id !== Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized. This order does not belong to you.',
                ], 403);
            }

            $order->load(['items', 'payment', 'address']);

            return response()->json([
                'status' => true,
                'message' => 'Order fetched successfully.',
                'data' => new OrderResource($order),
            ]);
        } catch (\Exception $e) {
            Log::error('Order show failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch order. Please try again.',
            ], 500);
        }
    }

    public function store(OrderStoreRequest $request): JsonResponse
    {
        try {
            $address = Address::findOrFail($request->address_id);
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your cart is empty. Add items before checkout.',
                ], 422);
            }

            $subtotal = $cartItems->sum('subtotal');
            $total = round($subtotal + self::SHIPPING_FEE, 2);

            if ($total < 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order total must be at least ₹1.',
                ], 422);
            }

            $order = DB::transaction(function () use ($address, $cartItems, $subtotal, $total) {
                $orderNumber = Order::generateOrderNumber();

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'address_id' => $address->id,
                    'order_number' => $orderNumber,
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'shipping_fee' => self::SHIPPING_FEE,
                    'total' => $total,
                ]);

                foreach ($cartItems as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'product_name' => $cartItem->product->name,
                        'quantity' => $cartItem->quantity,
                        'unit_price' => $cartItem->unit_price,
                        'subtotal' => $cartItem->subtotal,
                    ]);
                }

                $razorpayApi = new Api(config('razorpay.key_id'), config('razorpay.secret'));
                $razorpayOrder = $razorpayApi->order->create([
                    'amount' => (int) round($total * 100),
                    'currency' => 'INR',
                    'receipt' => $orderNumber,
                    'notes' => ['our_order_id' => (string) $order->id],
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'razorpay_order_id' => $razorpayOrder->id,
                    'amount' => $total,
                    'currency' => 'INR',
                    'status' => 'pending',
                ]);

                Cart::where('user_id', Auth::id())->delete();

                return $order->load(['items', 'payment']);
            });

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully. Complete payment to confirm.',
                'data' => new OrderResource($order),
            ], 201);
        } catch (ModelNotFoundException $e) {
            Log::warning('Order store: address not found', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'The selected address was not found.',
            ], 404);
        } catch (\Razorpay\Api\Errors\Error $e) {
            Log::error('Order store: Razorpay API error', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to process payment right now. Please try again shortly.',
            ], 502);
        } catch (\Exception $e) {
            Log::error('Order store failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to create order. Please try again.',
            ], 500);
        }
    }

    public function verifyPayment(VerifyPaymentRequest $request, Order $order): JsonResponse
    {
        try {
            if ($order->user_id !== Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized. This order does not belong to you.',
                ], 403);
            }

            if ($order->status !== 'pending') {
                return response()->json([
                    'status' => true,
                    'message' => 'Order is already paid.',
                    'data' => new OrderResource($order->load(['items', 'payment', 'address'])),
                ]);
            }

            $payment = $order->payment;
            if (! $payment || $payment->razorpay_order_id !== $request->razorpay_order_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid payment details for this order.',
                ], 422);
            }

            try {
                $api = new Api(config('razorpay.key_id'), config('razorpay.secret'));
                $api->utility->verifyPaymentSignature([
                    'razorpay_signature' => $request->razorpay_signature,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_order_id' => $request->razorpay_order_id,
                ]);
            } catch (SignatureVerificationError $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Payment verification failed. Invalid signature.',
                ], 400);
            }

            $payment->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'status' => 'captured',
            ]);
            $order->update(['status' => 'paid']);

            $order->load(['items', 'payment', 'address']);

            return response()->json([
                'status' => true,
                'message' => 'Payment verified successfully.',
                'data' => new OrderResource($order),
            ]);
        } catch (\Exception $e) {
            Log::error('Order verify payment failed', ['exception' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to verify payment. Please try again.',
            ], 500);
        }
    }
}

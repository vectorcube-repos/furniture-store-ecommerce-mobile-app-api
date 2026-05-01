<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Errors\SignatureVerificationError;
use Razorpay\Api\Utility;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret = config('razorpay.webhook_secret');

        if (empty($secret)) {
            return response()->json(['message' => 'Webhook not configured'], 500);
        }

        if (empty($signature)) {
            return response()->json(['message' => 'Missing signature'], 400);
        }

        try {
            $utility = new Utility;
            $utility->verifyWebhookSignature($payload, $signature, $secret);
        } catch (SignatureVerificationError $e) {
            Log::warning('Razorpay webhook signature verification failed');

            return response()->json(['message' => 'Invalid signature'], 400);
        }

        try {
            $data = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
            $event = $data['event'] ?? null;

            if ($event === 'payment.captured') {
                return $this->handlePaymentCaptured($data);
            }

            return response()->json(['message' => 'Event ignored'], 200);
        } catch (\Exception $e) {
            Log::error('Razorpay webhook processing failed', ['exception' => $e]);

            return response()->json(['message' => 'Internal error'], 500);
        }
    }

    private function handlePaymentCaptured(array $data): JsonResponse
    {
        $paymentEntity = $data['payload']['payment']['entity'] ?? null;

        if (! $paymentEntity) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $razorpayOrderId = $paymentEntity['order_id'] ?? null;
        $razorpayPaymentId = $paymentEntity['id'] ?? null;

        if (! $razorpayOrderId) {
            return response()->json(['message' => 'Missing order_id in payload'], 400);
        }

        $payment = Payment::where('razorpay_order_id', $razorpayOrderId)->first();

        if (! $payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        if ($payment->status === 'captured') {
            return response()->json(['message' => 'Already processed'], 200);
        }

        try {
            $payment->update([
                'razorpay_payment_id' => $razorpayPaymentId,
                'status' => 'captured',
            ]);

            $payment->order->update(['status' => 'paid']);
        } catch (\Exception $e) {
            Log::error('Razorpay webhook payment.captured DB update failed', ['exception' => $e]);

            return response()->json(['message' => 'Internal error'], 500);
        }

        return response()->json(['message' => 'OK'], 200);
    }
}

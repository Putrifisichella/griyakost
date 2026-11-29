<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentNotificationController extends Controller
{
    public function __invoke(Request $request, PaymentGatewayService $paymentGateway): JsonResponse
    {
        $payment = $paymentGateway->handleNotification($request->all());

        if (! $payment) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        return response()->json([
            'message' => 'Notification processed.',
            'status' => $payment->status,
        ]);
    }
}

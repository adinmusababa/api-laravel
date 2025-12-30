<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PaymentService;
use App\Http\Resources\PaymentResource;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService)
    {
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'payment_method' => 'required|in:cash,qris,transfer',
        ]);

        try {
            $payment = $this->paymentService->createPayment(
                $validated['transaction_id'],
                $validated['payment_method']
            );

            return $this->createdResponse(
                new PaymentResource($payment),
                'Payment created successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            // Ensure code is a valid HTTP status code (integer > 0)
            if (!is_int($code) || $code < 100 || $code > 599) {
                $code = 500;
            }
            return $this->errorResponse($e->getMessage(), $code);
        }
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'payment_reference' => 'required|string',
        ]);

        try {
            $payment = $this->paymentService->confirmPayment($validated['payment_reference']);

            return $this->successResponse(
                new PaymentResource($payment),
                'Payment confirmed successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            // Ensure code is a valid HTTP status code
             if (!is_int($code) || $code < 100 || $code > 599) {
                $code = 500;
            }
            return $this->errorResponse($e->getMessage(), $code);
        }
    }
}

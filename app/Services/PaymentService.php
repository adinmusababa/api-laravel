<?php

namespace App\Services;

use App\Http\Repositories\Eloquent\TransactionRepository;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentService
{
    public function __construct(
        private TransactionRepository $transactionRepository,
        private QrisService $qrisService
    ) {}

    public function createPayment(int $transactionId, string $paymentMethod)
    {
        return DB::transaction(function () use ($transactionId, $paymentMethod) {
            $transaction = $this->transactionRepository->find($transactionId);

            if (!$transaction) {
                throw new Exception('Transaction not found', 404);
            }

            if ($transaction->status !== 'pending') {
                throw new Exception('Transaction is not in pending status', 400);
            }

            $paymentData = [
                'transaction_id' => $transaction->id,
                'payment_method' => $paymentMethod,
                'amount' => $transaction->total,
                'status' => 'pending',
            ];

            // Handle QRIS payment
            if ($paymentMethod === 'qris') {
                $qrisData = $this->qrisService->generateQris($transaction);
                $paymentData['qris_url'] = $qrisData['qris_url'];
                $paymentData['payment_reference'] = $qrisData['reference'];
                $paymentData['expired_at'] = now()->addMinutes(30);
            }

            // Handle cash payment (auto-success)
            if ($paymentMethod === 'cash') {
                $paymentData['status'] = 'success';
                $paymentData['payment_reference'] = 'CASH-' . now()->format('YmdHis');

                $this->transactionRepository->updateStatus($transaction->id, 'paid');
            }

            $payment = Payment::create($paymentData);

            return $payment->load('transaction');
        });
    }

    public function confirmPayment(string $paymentReference)
    {
        return DB::transaction(function () use ($paymentReference) {
            $payment = Payment::where('payment_reference', $paymentReference)->first();

            if (!$payment) {
                throw new Exception('Payment not found', 404);
            }

            if ($payment->status === 'success') {
                throw new Exception('Payment already confirmed', 400);
            }

            $payment->update(['status' => 'success']);
            $this->transactionRepository->updateStatus($payment->transaction_id, 'paid');

            return $payment->load('transaction');
        });
    }
}

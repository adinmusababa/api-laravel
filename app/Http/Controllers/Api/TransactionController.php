<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TransactionService;
use App\Http\Resources\TransactionResource;
use App\Http\Requests\Transaction\CreateTransactionRequest;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService)
    {

    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only([
                'status',
                'user_id',
                'date_from',
                'date_to',
                'sort_by',
                'sort_order'
            ]);

            $perPage = $request->input('per_page', 15);
            $transactions = $this->transactionService->getAllTransactions($filters, $perPage);

            return $this->successResponse(
                TransactionResource::collection($transactions),
                'Transactions retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function store(CreateTransactionRequest $request)
    {
        try {
            $transaction = $this->transactionService->createTransaction(
                $request->validated(),
                $request->user()->id
            );

            return $this->createdResponse(
                new TransactionResource($transaction),
                'Transaction created successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }

    public function show(int $id)
    {
        try {
            $transaction = $this->transactionService->getTransactionById($id);

            return $this->successResponse(
                new TransactionResource($transaction),
                'Transaction retrieved successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }

    public function cancel(int $id)
    {
        try {
            $transaction = $this->transactionService->cancelTransaction($id);

            return $this->successResponse(
                new TransactionResource($transaction),
                'Transaction cancelled successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }
}

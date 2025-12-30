<?php

namespace App\Services;

use App\Http\Repositories\Contracts\TransactionRepositoryInterface;
use App\Http\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    protected TransactionRepositoryInterface $transactionRepository;
    protected ProductRepositoryInterface $productRepository;

    public function __construct(
        TransactionRepositoryInterface $transactionRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->transactionRepository = $transactionRepository;
        $this->productRepository = $productRepository;
    }

    public function getAllTransactions(array $filters = [], int $perPage = 15)
    {
        return $this->transactionRepository->paginate($perPage, $filters);
    }

    public function getTransactionById(int $id)
    {
        $transaction = $this->transactionRepository->find($id);

        if (!$transaction) {
            throw new \Exception('Transaction not found', 404);
        }

        return $transaction;
    }

    public function createTransaction(array $data, int $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate stock availability
            foreach ($data['items'] as $item) {
                $product = $this->productRepository->find($item['product_id']);

                if (!$product) {
                    throw new \Exception("Product with ID {$item['product_id']} not found", 404);
                }

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product {$product->name}", 400);
                }
            }

            // Calculate totals
            $subtotal = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                $product = $this->productRepository->find($item['product_id']);
                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ];
            }

            $tax = $data['tax'] ?? ($subtotal * 0.11); // PPN 11%
            $discount = $data['discount'] ?? 0;
            $total = $subtotal + $tax - $discount;

            // Create transaction
            $transaction = $this->transactionRepository->create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => $userId,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'status' => 'pending',
            ]);

            // Create transaction items
            foreach ($items as $item) {
                $transaction->items()->create($item);
            }

            // Update product stock
            foreach ($data['items'] as $item) {
                $this->productRepository->updateStock($item['product_id'], -$item['quantity']);
            }

            return $transaction->load(['items.product', 'user']);
        });
    }

    public function cancelTransaction(int $id)
    {
        return DB::transaction(function () use ($id) {
            $transaction = $this->getTransactionById($id);

            if ($transaction->status !== 'pending') {
                throw new \Exception('Only pending transactions can be cancelled', 400);
            }

            // Restore stock
            foreach ($transaction->items as $item) {
                $this->productRepository->updateStock($item->product_id, $item->quantity);
            }

            $this->transactionRepository->updateStatus($id, 'cancelled');

            return $transaction->fresh();
        });
    }

    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(6));

        return "{$prefix}-{$date}-{$random}";
    }
}

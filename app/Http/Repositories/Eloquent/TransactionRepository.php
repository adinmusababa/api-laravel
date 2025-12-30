<?php

namespace App\Http\Repositories\Eloquent;

use App\Http\Repositories\Contracts\TransactionRepositoryInterface;
use App\Models\Transaction;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function __construct(protected Transaction $model)
    {
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'items.product', 'payment']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return $this->model->with(['user', 'items.product', 'payment'])->find($id);
    }

    public function findByInvoice(string $invoiceNumber)
    {
        return $this->model->with(['user', 'items.product', 'payment'])
            ->where('invoice_number', $invoiceNumber)
            ->first();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $transaction = $this->find($id);
        if ($transaction) {
            $transaction->update($data);
            return $transaction->fresh();
        }
        return null;
    }

    public function updateStatus(int $id, string $status)
    {
        $transaction = $this->find($id);
        if ($transaction) {
            $transaction->update([
                'status' => $status,
                'paid_at' => $status === 'paid' ? now() : null,
            ]);
            return $transaction;
        }
        return null;
    }
}

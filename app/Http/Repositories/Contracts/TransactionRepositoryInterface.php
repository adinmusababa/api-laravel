<?php

namespace App\Http\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface TransactionRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function find(int $id);
    public function findByInvoice(string $invoiceNumber);
    public function create(array $data);
    public function update(int $id, array $data);
    public function updateStatus(int $id, string $status);
}

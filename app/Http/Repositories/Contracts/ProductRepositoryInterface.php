<?php

namespace App\Http\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function find(int $id);
    public function findBySku(string $sku);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
    public function updateStock(int $id, int $quantity): bool;
}
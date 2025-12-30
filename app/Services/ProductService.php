<?php

namespace App\Services;

use App\Http\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts(array $filters = [], int $perPage = 15)
    {
        return $this->productRepository->paginate($perPage, $filters);
    }

    public function getProductById(int $id)
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            throw new \Exception('Product not found', 404);
        }

        return $product;
    }

    public function createProduct(array $data)
    {
        // Generate SKU if not provided
        if (!isset($data['sku'])) {
            $data['sku'] = $this->generateSku($data['name']);
        }

        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data)
    {
        $product = $this->productRepository->update($id, $data);

        if (!$product) {
            throw new \Exception('Product not found', 404);
        }

        return $product;
    }

    public function deleteProduct(int $id)
    {
        $deleted = $this->productRepository->delete($id);

        if (!$deleted) {
            throw new \Exception('Product not found', 404);
        }

        return true;
    }

    public function updateStock(int $id, int $quantity)
    {
        return $this->productRepository->updateStock($id, $quantity);
    }

    protected function generateSku(string $name): string
    {
        $prefix = strtoupper(substr($name, 0, 3));
        $random = strtoupper(Str::random(5));
        $timestamp = now()->format('ymd');

        return "{$prefix}-{$timestamp}-{$random}";
    }
}

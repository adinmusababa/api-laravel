<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Resources\ProductResource;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService)
    {

    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only([
                'category_id',
                'is_active',
                'search',
                'low_stock',
                'sort_by',
                'sort_order'
            ]);

            $perPage = $request->input('per_page', 15);
            $products = $this->productService->getAllProducts($filters, $perPage);

            return $this->successResponse(
                ProductResource::collection($products),
                'Products retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $product = $this->productService->createProduct($request->validated());

            return $this->createdResponse(
                new ProductResource($product),
                'Product created successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function show(int $id)
    {
        try {
            $product = $this->productService->getProductById($id);

            return $this->successResponse(
                new ProductResource($product),
                'Product retrieved successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        try {
            $product = $this->productService->updateProduct($id, $request->validated());

            return $this->successResponse(
                new ProductResource($product),
                'Product updated successfully'
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->productService->deleteProduct($id);

            return $this->successResponse(null, 'Product deleted successfully');
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return $this->errorResponse($e->getMessage(), $code);
        }
    }
}

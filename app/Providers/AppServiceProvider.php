<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Repositories\Contracts\ProductRepositoryInterface;
use App\Http\Repositories\Contracts\TransactionRepositoryInterface;
use App\Http\Repositories\Eloquent\ProductRepository;
use App\Http\Repositories\Eloquent\TransactionRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, TransactionRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
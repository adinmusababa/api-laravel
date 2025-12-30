<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Metrics
        $today = now()->format('Y-m-d');
        
        $todaySales = Transaction::whereDate('created_at', $today)
            ->sum('total');
            
        $todayTransactionsCount = Transaction::whereDate('created_at', $today)
            ->count();
            
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        
        $lowStockCount = Product::query()->lowStock()->count();

        // Recent Transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Top Products (Simple implementation)
        // ideally this should be a complex query on transaction_items
        $topProducts = Product::withCount(['transactionItems as sold_count' => function($query) {
                $query->select(\DB::raw('sum(quantity)'));
            }])
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'todaySales',
            'todayTransactionsCount',
            'totalProducts',
            'activeProducts',
            'pendingTransactions',
            'lowStockCount',
            'recentTransactions',
            'topProducts'
        ));
    }
}

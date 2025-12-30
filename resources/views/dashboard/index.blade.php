@extends('layouts.app')

@section('title', 'Dashboard - UMKM System')
@section('header', 'Dashboard')

@section('content')
<!-- Metrics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Today Sales -->
    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-indigo-100 text-sm font-medium">Penjualan Hari Ini</p>
                <h3 class="text-2xl font-bold mt-1">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
            </div>
            <span class="p-2 bg-white bg-opacity-20 rounded-lg text-xl">💰</span>
        </div>
        <p class="text-indigo-100 text-sm">{{ $todayTransactionsCount }} transaksi</p>
    </div>

    <!-- Total Products -->
    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-emerald-100 text-sm font-medium">Total Produk</p>
                <h3 class="text-2xl font-bold mt-1">{{ $totalProducts }}</h3>
            </div>
            <span class="p-2 bg-white bg-opacity-20 rounded-lg text-xl">📦</span>
        </div>
        <p class="text-emerald-100 text-sm">{{ $activeProducts }} aktif</p>
    </div>

    <!-- Pending -->
    <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-blue-100 text-sm font-medium">Transaksi Pending</p>
                <h3 class="text-2xl font-bold mt-1">{{ $pendingTransactions }}</h3>
            </div>
            <span class="p-2 bg-white bg-opacity-20 rounded-lg text-xl">⏳</span>
        </div>
        <p class="text-blue-100 text-sm">Menunggu pembayaran</p>
    </div>

    <!-- Low Stock -->
    <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-xl p-6 text-white shadow-lg">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-orange-100 text-sm font-medium">Stok Menipis</p>
                <h3 class="text-2xl font-bold mt-1">{{ $lowStockCount }}</h3>
            </div>
            <span class="p-2 bg-white bg-opacity-20 rounded-lg text-xl">⚠️</span>
        </div>
        <p class="text-orange-100 text-sm">Perlu restock segera</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Transaksi Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-indigo-600 text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Invoice</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $transaction->invoice_number }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = [
                                    'paid' => 'bg-green-100 text-green-700',
                                    'pending' => 'bg-blue-100 text-blue-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                ];
                                $class = $statusClasses[$transaction->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $class }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Produk Terlaris</h3>
        </div>
        <div class="p-6 space-y-4">
            @forelse($topProducts as $product)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 font-bold">
                        {{ substr($product->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">Stok: {{ $product->stock }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-indigo-600">{{ $product->sold_count ?? 0 }}</p>
                    <p class="text-xs text-gray-400">Terjual</p>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-500 py-4">Belum ada data penjualan</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

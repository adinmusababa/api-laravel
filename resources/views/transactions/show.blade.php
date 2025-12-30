@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number)
@section('header')
    <div class="flex items-center space-x-2">
        <a href="{{ route('transactions.index') }}" class="text-gray-400 hover:text-gray-600">
            <span>←</span>
        </a>
        <span>{{ $transaction->invoice_number }}</span>
    </div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Detail -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Item Transaksi</h3>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Produk</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3 text-center">Qty</th>
                        <th class="px-6 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($transaction->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                            <p class="text-xs text-gray-500">SKU: {{ $item->product->sku ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-right font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right font-bold">Total</td>
                        <td class="px-6 py-4 text-right font-bold text-indigo-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Informasi Pembayaran</h3>
            <div class="space-y-4">
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500">Status</span>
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
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500">Metode</span>
                    <span class="font-medium capitalize">{{ $transaction->payment->payment_method ?? '-' }}</span>
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500">Waktu Transaksi</span>
                    <span class="font-medium text-right">{{ $transaction->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Kasir/User</span>
                    <span class="font-medium">{{ $transaction->user->name ?? 'System' }}</span>
                </div>
            </div>
            
            @if($transaction->status === 'pending')
            <div class="mt-6 pt-6 border-t border-gray-100">
                <form action="{{ route('pos.checkout') }}" method="POST">
                    @csrf
                     <!-- Re-confirm logic could go here, but avoiding complexity for now -->
                     <button type="button" class="w-full bg-gray-100 text-gray-400 py-2 rounded-lg cursor-not-allowed">
                        Menunggu Pembayaran
                     </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

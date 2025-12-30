@extends('layouts.app')

@section('title', 'Kasir - UMKM System')
@section('header', 'Point of Sale')

@section('content')
<div class="h-[calc(100vh-8rem)] flex flex-col md:flex-row gap-6">
    <!-- Product Grid -->
    <div class="w-full md:w-2/3 flex flex-col">
        <!-- Search & Filter -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4 flex gap-4">
            <form action="{{ route('pos.index') }}" method="GET" class="flex-1 flex gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <select name="category" onchange="this.form.submit()" class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">🔍</button>
            </form>
        </div>

        <!-- Products -->
        <div class="flex-1 overflow-y-auto pr-2">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse($products as $product)
                <form action="{{ route('pos.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="w-full text-left bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-200 transition-all h-full flex flex-col group {{ $product->stock < 1 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $product->stock < 1 ? 'disabled' : '' }}>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-sm mb-1 group-hover:text-indigo-600 truncate">{{ $product->name }}</h4>
                            <p class="text-xs text-gray-500 mb-2">Stok: {{ $product->stock }}</p>
                        </div>
                        <p class="font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </button>
                </form>
                @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    Produk tidak ditemukan
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="w-full md:w-1/3 flex flex-col bg-white rounded-xl shadow-lg border border-gray-100 h-full">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-800">Keranjang</h2>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            @forelse($cart as $id => $details)
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h4 class="font-medium text-gray-800 mb-1">{{ $details['name'] }}</h4>
                    <p class="text-sm font-bold text-indigo-600">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Update Qty Form -->
                    <form action="{{ route('pos.update') }}" method="POST" class="flex items-center">
                        @csrf
                        <input type="hidden" name="id" value="{{ $id }}">
                        <!-- Minus -->
                        @if($details['quantity'] > 1)
                            <button type="submit" name="quantity" value="{{ $details['quantity'] - 1 }}" class="w-8 h-8 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600">-</button>
                        @else
                            <button type="submit" form="remove-{{$id}}" class="w-8 h-8 rounded bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-600">×</button>
                        @endif
                        
                        <span class="w-10 text-center text-sm font-medium">{{ $details['quantity'] }}</span>

                        <!-- Plus -->
                        <button type="submit" name="quantity" value="{{ $details['quantity'] + 1 }}" class="w-8 h-8 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600">+</button>
                    </form>
                    
                    <!-- Hidden remove form for the "x" button logic -->
                    <form id="remove-{{$id}}" action="{{ route('pos.remove') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="id" value="{{ $id }}">
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-12 text-gray-400">
                <span class="text-4xl block mb-2">🛒</span>
                Keranjang kosong
            </div>
            @endforelse
        </div>

        <!-- Checkout Section -->
        <div class="p-6 bg-gray-50 border-t border-gray-100">
            <div class="flex justify-between mb-2 text-sm">
                <span class="text-gray-600">Subtotal</span>
                <span>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between mb-6 text-xl font-bold text-gray-800">
                <span>Total</span>
                <span>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
            </div>

            <form action="{{ route('pos.checkout') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cash" class="peer sr-only" checked>
                        <div class="text-center py-2 rounded-lg border border-gray-300 peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:text-green-700 transition-all">
                            💵 Tunai
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="peer sr-only">
                        <div class="text-center py-2 rounded-lg border border-gray-300 peer-checked:bg-blue-50 peer-checked:border-blue-500 peer-checked:text-blue-700 transition-all">
                            📱 QRIS
                        </div>
                    </label>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition-transform transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed" {{ count($cart) == 0 ? 'disabled' : '' }}>
                    Bayar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

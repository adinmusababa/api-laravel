<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Services\TransactionService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function __construct(
        private TransactionService $transactionService,
        private PaymentService $paymentService
    ) {}

    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->when($request->category, function($q) use ($request) {
                $q->where('category_id', $request->category);
            })
            ->when($request->search, function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('sku', 'like', "%{$request->search}%");
            })
            ->get();
            
        $categories = Category::where('is_active', true)->get();
        $cart = session()->get('cart', []);
        
        // Calculate totals
        $cartTotal = 0;
        foreach($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        return view('pos.index', compact('products', 'categories', 'cart', 'cartTotal'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            if($cart[$product->id]['quantity'] + 1 > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi');
            }
            $cart[$product->id]['quantity']++;
        } else {
            if($product->stock < 1) {
                return back()->with('error', 'Stok habis');
            }
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "id" => $product->id
            ];
        }

        session()->put('cart', $cart);
        return back(); // No message needed for rapid adding
    }

    public function updateCart(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            $product = Product::find($request->id);
            
            if($request->quantity > $product->stock) {
                 return back()->with('error', 'Stok maksimal: ' . $product->stock);
            }
            
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
        }
        return back();
    }

    public function removeFromCart(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }
        return back();
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        
        if(!$cart || count($cart) == 0) {
            return back()->with('error', 'Keranjang kosong');
        }

        try {
            // Prepare items for TransactionService
            $items = [];
            foreach($cart as $id => $details) {
                $items[] = [
                    'product_id' => $id,
                    'quantity' => $details['quantity']
                ];
            }

            // Create Transaction
            $transaction = $this->transactionService->createTransaction([
                'items' => $items
            ], auth()->id());

            // Process Payment (Auto Confirm for Cash/Simple flow for demo)
            $paymentMethod = $request->payment_method ?? 'cash';
            
            $this->paymentService->createPayment($transaction->id, $paymentMethod);
            
            // Clear cart
            session()->forget('cart');

            return redirect()->route('transactions.show', $transaction->id)
                ->with('success', 'Transaksi berhasil dibuat!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }
}

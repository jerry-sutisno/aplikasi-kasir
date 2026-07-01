<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
// use App\Models\TransactionDetail; // Pastikan lu punya Model ini
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Tampilan utama kasir (Point of Sale)
     */
    public function index()
    {
        // Bersihin penulisan namespace
        $products = Product::all();
        
        $cart = session()->get('cart', []);
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $discount = ($total > 100000) ? $total * 0.1 : 0; 
        
        $grandTotal = $total - $discount;

        return view('kasir.transaction.index', compact('products', 'cart', 'discount', 'grandTotal'));
    }

    /**
     * Masukkan produk ke keranjang belanja
     */
    public function addToCart(Request $request) 
    {
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock <= 0) {
            return back()->with('error', 'Stok ' . $product->name . ' abis bro!');
        }

        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) { 
            $cart[$product->id]['quantity']++; 
        } else { 
            $cart[$product->id] = [
                "name"     => $product->name, 
                "quantity" => 1, 
                "price"    => $product->price
            ]; 
        }

        session()->put('cart', $cart);
        return redirect()->back();
    }

    /**
     * Proses simpan transaksi ke database
     */
    public function store(Request $request) 
    {
        $cart = session()->get('cart');
        if(!$cart) return back()->with('error', 'Keranjang kosong!');

        $total = 0;
        foreach($cart as $item) { 
            $total += $item['price'] * $item['quantity']; 
        }
        
        $discount = ($total > 100000) ? $total * 0.1 : 0;
        $finalPrice = $total - $discount;

        if($request->pay_amount < $finalPrice) {
            return back()->with('error', 'Uang kurang!');
        }

        try {
            $transactionId = null;
            
            DB::transaction(function () use ($cart, $total, $discount, $finalPrice, $request, &$transactionId) {
                
                // 1. Simpan Header Transaksi
                $trx = Transaction::create([
                    'user_id'        => Auth::id(),
                    'invoice_number' => 'INV-' . date('Ymd') . rand(100, 999),
                    'total_price'    => $total,
                    'discount'       => $discount,
                    'final_price'    => $finalPrice,
                    'paid_amount'    => $request->pay_amount,
                    'change_amount'  => $request->pay_amount - $finalPrice,
                ]);
                
                $transactionId = $trx->id;
                
                // 2. Loop keranjang belanja
                foreach($cart as $id => $details) {
                    // Potong stok
                    Product::find($id)->decrement('stock', $details['quantity']);
                    
                    // [! PENTING !] 3. Simpan Detail Transaksi
                    // Buka komen ini kalau lu udah bikin tabel & model TransactionDetail. 
                    // Kalau lu skip ini, sistem laporan lu bakal ampas.
                    /*
                    TransactionDetail::create([
                        'transaction_id' => $trx->id,
                        'product_id'     => $id,
                        'quantity'       => $details['quantity'],
                        'price'          => $details['price'],
                        'subtotal'       => $details['price'] * $details['quantity']
                    ]);
                    */
                }
            });

            session()->forget('cart');
            
            // PERBAIKAN 2: Jangan hardcode URL, pake route() biar konsisten
            return redirect()->route('kasir.report.show', $transactionId);

        } catch (\Exception $e) { 
            return back()->with('error', 'Gagal: ' . $e->getMessage()); 
        }
    }

    /**
     * Kosongkan keranjang belanja
     */
    public function clearCart() 
    { 
        session()->forget('cart'); 
        return redirect()->back(); 
    }
}
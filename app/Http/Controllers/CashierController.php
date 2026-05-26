<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index()
    {
        $products = Product::with('sizes')->get()->filter(function($p) {
            return $p->total_stock > 0;
        });
        return view('kasir.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|json',
        ]);

        $cart = json_decode($request->cart, true);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();
        try {
            $total_amount = 0;
            
            $sale = Sale::create([
                'total_amount' => 0, // Will update later
            ]);

            foreach ($cart as $item) {
                $product = Product::findOrFail($item['id']);
                
                $productSize = \App\Models\ProductSize::where('product_id', $product->id)
                    ->where('size', $item['size'])->first();

                if (!$productSize || $productSize->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} ukuran {$item['size']} tidak cukup!");
                }

                $subtotal = $item['quantity'] * $product->price;
                $total_amount += $subtotal;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'size' => $item['size'],
                    'quantity' => $item['quantity'],
                    'price_per_item' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $productSize->decrement('stock', $item['quantity']);
            }

            $sale->update(['total_amount' => $total_amount]);

            DB::commit();
            return redirect()->route('kasir.index')->with('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Restock;
use App\Models\Sale;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSales = Sale::sum('total_amount');
        $totalRestocks = Restock::sum('total_cost');
        
        return view('admin.index', compact('totalProducts', 'totalSales', 'totalRestocks'));
    }

    public function products()
    {
        $products = Product::with('sizes')->get();
        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'price' => 'required|numeric',
            'sizes' => 'nullable|array',
            'stocks' => 'nullable|array',
        ]);

        $product = Product::create($request->only(['name', 'category', 'price']));
        
        if ($request->has('sizes') && $request->has('stocks')) {
            foreach ($request->sizes as $index => $size) {
                if ($size) {
                    $product->sizes()->create([
                        'size' => $size,
                        'stock' => $request->stocks[$index] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products_edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'price' => 'required|numeric',
            'sizes' => 'nullable|array',
            'stocks' => 'nullable|array',
        ]);

        $product->update($request->only(['name', 'category', 'price']));
        
        // delete old sizes
        $product->sizes()->delete();

        if ($request->has('sizes') && $request->has('stocks')) {
            foreach ($request->sizes as $index => $size) {
                if ($size) {
                    $product->sizes()->create([
                        'size' => $size,
                        'stock' => $request->stocks[$index] ?? 0,
                    ]);
                }
            }
        }
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui');
    }

    public function restocks()
    {
        $products = Product::with('sizes')->get();
        $restocks = Restock::with('product')->latest()->get();
        return view('admin.restocks', compact('products', 'restocks'));
    }

    public function storeRestock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'cost_per_item' => 'required|numeric|min:0',
        ]);

        $total_cost = $request->quantity * $request->cost_per_item;

        Restock::create([
            'product_id' => $request->product_id,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'cost_per_item' => $request->cost_per_item,
            'total_cost' => $total_cost,
        ]);

        $productSize = \App\Models\ProductSize::where('product_id', $request->product_id)
            ->where('size', $request->size)->first();
        if ($productSize) {
            $productSize->increment('stock', $request->quantity);
        } else {
            \App\Models\ProductSize::create([
                'product_id' => $request->product_id,
                'size' => $request->size ?? '-',
                'stock' => $request->quantity
            ]);
        }

        return redirect()->route('admin.restocks')->with('success', 'Stok berhasil ditambahkan');
    }

    public function editRestock(Restock $restock)
    {
        $products = Product::all();
        return view('admin.restocks_edit', compact('restock', 'products'));
    }

    public function updateRestock(Request $request, Restock $restock)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'cost_per_item' => 'required|numeric|min:0',
        ]);

        // Revert old stock
        $oldProductSize = \App\Models\ProductSize::where('product_id', $restock->product_id)
            ->where('size', $restock->size)->first();
        if ($oldProductSize) {
            $oldProductSize->decrement('stock', $restock->quantity);
        }

        $total_cost = $request->quantity * $request->cost_per_item;

        $restock->update([
            'product_id' => $request->product_id,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'cost_per_item' => $request->cost_per_item,
            'total_cost' => $total_cost,
        ]);

        // Apply new stock
        $newProductSize = \App\Models\ProductSize::where('product_id', $request->product_id)
            ->where('size', $request->size)->first();
        if ($newProductSize) {
            $newProductSize->increment('stock', $request->quantity);
        } else {
            \App\Models\ProductSize::create([
                'product_id' => $request->product_id,
                'size' => $request->size ?? '-',
                'stock' => $request->quantity
            ]);
        }

        return redirect()->route('admin.restocks')->with('success', 'Restock berhasil diperbarui');
    }

    public function destroyRestock(Restock $restock)
    {
        // Revert stock
        $productSize = \App\Models\ProductSize::where('product_id', $restock->product_id)
            ->where('size', $restock->size)->first();
        if ($productSize) {
            $productSize->decrement('stock', $restock->quantity);
        }

        $restock->delete();
        return redirect()->route('admin.restocks')->with('success', 'Restock berhasil dihapus');
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $salesQuery = Sale::with('items.product')->latest();
        $restocksQuery = Restock::with('product')->latest();

        if ($startDate) {
            $salesQuery->whereDate('created_at', '>=', $startDate);
            $restocksQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $salesQuery->whereDate('created_at', '<=', $endDate);
            $restocksQuery->whereDate('created_at', '<=', $endDate);
        }

        $sales = $salesQuery->get();
        $restocks = $restocksQuery->get();

        return view('admin.reports', compact('sales', 'restocks', 'startDate', 'endDate'));
    }

    public function printReports(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type', 'sales');

        if ($type === 'restocks') {
            $query = Restock::with('product')->latest();
        } else {
            $query = Sale::with('items.product')->latest();
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $data = $query->get();

        return view('admin.reports_print', compact('data', 'type', 'startDate', 'endDate'));
    }
}

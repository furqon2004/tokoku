<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $products = Product::with(['vendor', 'category'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('vendor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $search]);

        return view('admin.products.index', compact('products', 'search'));
    }


    // Lihat Detail Produk (opsional)
    public function show($id)
    {
        $product = Product::with(['vendor', 'category', 'reviews'])
            ->findOrFail($id);

        return view('admin.products.show', compact('product'));
    }

    // Hapus Produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Sinkronisasi stok & status (dipanggil dari OrderController)
     */
    public function syncStatus(Product $product)
    {
        $product->autoStatus();
        $product->save();
    }
    
}

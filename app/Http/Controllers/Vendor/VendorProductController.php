<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('vendor_id', Auth::id());

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(10);

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->price > 9999999999999) {
            return back()->withErrors('Harga terlalu besar.');
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['vendor_id'] = Auth::id();

        if ($validated['stock'] == 0) {
            $validated['status'] = 'suspended';
        } elseif ($validated['stock'] <= 5) {
            $validated['status'] = 'low_stock';
        } else {
            $validated['status'] = 'active';
        }

        Product::create($validated);

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Produk berhasil dibuat.');
    }

    public function edit($id)
    {
        $product = Product::where('vendor_id', Auth::id())->findOrFail($id);
        $categories = Category::all();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('vendor_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($validated['stock'] == 0) {
            $validated['status'] = 'suspended';
        } elseif ($validated['stock'] <= 5) {
            $validated['status'] = 'low_stock';
        } else {
            $validated['status'] = 'active';
        }

        $product->update($validated);

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::where('vendor_id', Auth::id())->findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}

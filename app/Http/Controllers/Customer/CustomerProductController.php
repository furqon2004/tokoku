<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CustomerProductController extends Controller
{
    public function recommendedProducts()
    {
        $recommended = Product::with(['vendor.vendorProfile'])
            ->inRandomOrder()
            ->take(20)
            ->get();

        return view('customer.products.recommended', compact('recommended'));
    }
    // Menampilkan detail produk
    public function show($id)
    {
        // Ambil produk dengan vendor dan review
        $product = Product::with([
            'vendor.vendorProfile',
            'reviews.user'
        ])
            ->withAvg('reviews', 'rating') // rata-rata rating
            ->withCount('reviews') // jumlah ulasan
            ->findOrFail($id);

        $hasPurchased = false;
        $isWishlisted = false;

        if (Auth::check()) {
            $user = Auth::user();

            // Cek apakah user sudah membeli produk ini (hanya order completed)
            $hasPurchased = $user->orders()
                ->where('status', 'completed')
                ->whereHas('items', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->exists();

            // Cek apakah produk ada di wishlist user
            $isWishlisted = $user->wishlist()
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('customer.products.show', [
            'product' => $product,
            'hasPurchased' => $hasPurchased,
            'isWishlisted' => $isWishlisted
        ]);
    }
    public function guestDashboard()
    {
        $recommended = Product::with('vendor.vendorProfile')
            ->inRandomOrder()
            ->take(20)
            ->get();

        return view('guest.dashboard', compact('recommended'));
    }


}

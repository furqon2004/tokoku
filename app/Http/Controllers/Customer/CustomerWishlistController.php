<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class CustomerWishlistController extends Controller
{
    // Tampilkan wishlist customer
    public function wishlistIndex()
    {
        $user = Auth::user();

        // Ambil produk yang ada di wishlist
        $wishlistProducts = $user->wishlist()->get();

        // Format array untuk blade
        $wishlist = $wishlistProducts->mapWithKeys(function ($product) {
            return [
                $product->id => [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                ]
            ];
        })->toArray();

        return view('customer.wishlist.index', compact('wishlist'));
    }


    // Tambah ke wishlist
    public function storeWishlist($productId)
    {
        $user = Auth::user();

        if (!$user->wishlist->contains($productId)) {
            $user->wishlist()->attach($productId);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke wishlist!');
    }

    public function destroyWishlist($productId)
    {
        $user = Auth::user();
        $user->wishlist()->detach($productId);

        return back()->with('success', 'Produk berhasil dihapus dari wishlist!');
    }


}

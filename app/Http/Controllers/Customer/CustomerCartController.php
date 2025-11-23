<?php

namespace App\Http\Controllers\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;


class CustomerCartController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil daftar produk dari pivot "cart"
        $cartItems = $user->cartItems()
            ->with('vendor.vendorProfile')
            ->get();

        return view('customer.cart.index', compact('cartItems'));
    }

    public function store($productId)
    {
        $user = Auth::user();

        // Tambah produk ke cart
        $item = $user->cartItems()->where('product_id', $productId)->first();

        if ($item) {
            $user->cartItems()->updateExistingPivot($productId, [
                'quantity' => $item->pivot->quantity + 1
            ]);
        } else {
            $user->cartItems()->attach($productId, ['quantity' => 1]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function remove($productId)
    {
        Auth::user()->cartItems()->detach($productId);

        return back()->with('success', 'Produk dihapus dari keranjang!');
    }
    public function checkoutCart()
    {
        $user = Auth::user();
        $cartItems = $user->cartItems; // ambil collection produk dari pivot

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang kosong.');
        }

        // Hitung total order
        $total = $cartItems->sum(function ($product) {
            return $product->price * $product->pivot->quantity;
        });

        // Buat order instan
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_price' => $total
        ]);

        // Tambahkan item ke order_items
        foreach ($cartItems as $product) {
            $order->items()->create([
                'product_id' => $product->id,
                'qty' => $product->pivot->quantity,
                'price' => $product->price
            ]);
        }

        // Kosongkan keranjang
        $user->cartItems()->detach();

        // Redirect ke halaman checkout
        return redirect()->route('customer.checkout.page', ['orderId' => $order->id]);
    }
    public function updateQuantity($productId, Request $request)
    {
        $user = Auth::user();

        $item = $user->cartItems()->where('product_id', $productId)->first();

        if (!$item) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $action = $request->input('action');

        if ($action === 'increase') {
            $user->cartItems()->updateExistingPivot($productId, [
                'quantity' => $item->pivot->quantity + 1
            ]);
        } elseif ($action === 'decrease') {
            $newQty = $item->pivot->quantity - 1;
            if ($newQty < 1) {
                $user->cartItems()->detach($productId);
            } else {
                $user->cartItems()->updateExistingPivot($productId, [
                    'quantity' => $newQty
                ]);
            }
        }

        return back()->with('success', 'Kuantitas berhasil diperbarui.');
    }




}

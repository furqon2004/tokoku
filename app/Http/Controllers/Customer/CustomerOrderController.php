<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    // Checkout langsung 1 produk
    public function checkoutNow($productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock < 1) {
            return back()->with('error', 'Stock produk tidak mencukupi.');
        }

        $user = Auth::user();

        // Buat order sementara (pending)
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_price' => $product->price
        ]);

        // Tambahkan produk ke order items
        $order->items()->create([
            'product_id' => $product->id,
            'qty' => 1,
            'price' => $product->price
        ]);

        return redirect()->route('customer.checkout.page', ['orderId' => $order->id])
            ->with('success', 'Produk ditambahkan ke checkout.');
    }

    // Halaman checkout
    public function checkoutPage(Request $request)
    {
        // Ambil orderId dari query string
        $orderId = $request->query('orderId');

        if (!$orderId) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Order tidak ditemukan.');
        }

        // Ambil order beserta item dan product
        $order = Order::with('items.product')->findOrFail($orderId);

        // Profil user untuk pre-fill alamat
        $userProfile = Auth::user()->profile ?? null;

        return view('customer.orders.checkout_page', [
            'order' => $order,
            'userProfile' => $userProfile
        ]);
    }



    // Proses order: set completed dan kurangi stock
    public function processOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'address' => 'required|string|max:1000',
        ]);

        $order = Order::with('items.product')->findOrFail($request->order_id);

        $order->update([
            'status' => 'completed',
            'address' => $request->address,
            'phone' => $request->phone,
            'recipient_name' => $request->name,
        ]);


        // Kurangi stock
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product->stock >= $item->qty) {
                $product->decrement('stock', $item->qty);
            } else {
                return back()->with('error', "Stock produk {$product->name} tidak cukup.");
            }
        }

        return redirect()->route('customer.orders.index')
            ->with('success', 'Order berhasil diproses. Stock produk sudah dikurangi.');
    }
    public function orderHistory()
    {
        $user = Auth::user();

        // Gunakan paginate, misal 10 order per halaman
        $orders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10); // <-- paginate() bukan get()

        return view('customer.orders.index', compact('orders'));
    }
    public function showOrder($orderId)
    {
        $user = Auth::user();

        // Pastikan order milik user
        $order = Order::with('items.product')
            ->where('user_id', $user->id)
            ->findOrFail($orderId);

        return view('customer.orders.show', compact('order'));
    }

    public function destroy($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->delete();

        return redirect()->route('customer.orders.index')
            ->with('success', 'Order berhasil dihapus.');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stock tidak cukup');
        }

        DB::transaction(function () use ($product, $request) {

            // Kurangi stock
            $product->stock -= $request->quantity;
            $product->autoStatus(); 
            $product->save();

            Order::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'status' => 'pending',
            ]);
        });

        return back()->with('success', 'Order berhasil dibuat');
    }
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,completed,canceled',
        ]);

        DB::transaction(function () use ($order, $request) {
            if ($request->status === 'canceled' && $order->status !== 'canceled') {
                $product = $order->product;
                $product->stock += $order->quantity;
                $product->autoStatus();
                $product->save();
            }
            $order->status = $request->status;
            $order->save();
        });

        return back()->with('success', 'Order status diperbarui');
    }
}

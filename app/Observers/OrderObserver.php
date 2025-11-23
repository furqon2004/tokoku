<?php
namespace App\Observers;

use App\Models\Order;
use App\Models\Product;

class OrderObserver
{
    public function created(Order $order)
    {
        // Kurangi stok ketika order dibuat
        foreach ($order->items as $item) {
            $product = $item->product;
            $product->stock -= $item->qty;

            // Jika stok habis → suspend
            if ($product->stock <= 0) {
                $product->stock = 0;
                $product->status = 'suspended';
            }

            $product->save();
        }
    }

    public function updated(Order $order)
    {
        // Jika order dibatalkan
        if ($order->isDirty('status') && $order->status == 'cancelled') {
            foreach ($order->items as $item) {
                $product = $item->product;
                $product->stock += $item->qty;

                // Jika stok > 0 → aktifkan kembali
                if ($product->stock > 0) {
                    $product->status = 'active';
                }

                $product->save();
            }
        }
    }
}

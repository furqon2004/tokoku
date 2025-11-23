<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class VendorOrderController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();

        $orders = Order::whereHas('items.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })
            ->with([
                'items' => function ($q) use ($vendorId) {
                    $q->whereHas('product', fn($p) => $p->where('vendor_id', $vendorId));
                },
                'user'
            ])
            ->latest()
            ->paginate(10);

        return view('vendor.orders.index', compact('orders'));
    }
}

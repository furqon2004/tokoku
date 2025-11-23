<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();

        $totalProducts = Product::where('vendor_id', $vendorId)->count();

        $totalOrders = Order::whereHas('items.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->count();

        $totalRevenue = OrderItem::whereHas('product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })
            ->selectRaw('SUM(price * qty) as total')
            ->value('total');
        $totalEarnings = OrderItem::whereHas('product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })
            ->get()
            ->sum(fn($item) => $item->subtotal);

        return view('vendor.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'totalEarnings'
        ));
    }
}

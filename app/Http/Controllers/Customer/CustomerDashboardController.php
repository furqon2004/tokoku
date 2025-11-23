<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profile;

        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $wishlist = $user->wishlist ?? [];

        $searchQuery = null;
        $productQuery = Product::withCount('reviews')->with('vendor.vendorProfile');

        if ($request->has('q') && $request->q) {
            $searchQuery = $request->q;

            $productQuery->where(function ($query) use ($searchQuery) {
                $query->where('name', 'like', "%{$searchQuery}%")
                    ->orWhere('description', 'like', "%{$searchQuery}%");
            })->latest();
        } else {
            $productQuery->inRandomOrder();
        }

        $recommended = $productQuery->paginate(12)->withQueryString();

        return view('customer.dashboard', compact(
            'user',
            'profile',
            'orders',
            'wishlist',
            'recommended',
            'searchQuery'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'vendorCount' => User::where('role', 'vendor')->count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
        ]);
    }
}

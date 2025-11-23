<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminVendorController extends Controller
{
    public function index()
    {
        // vendor yang menunggu verifikasi
        $pendingVendors = User::where('role', 'vendor')
            ->where('is_verified', false)
            ->get();

        // vendor yang sudah diverifikasi
        $verifiedVendors = User::where('role', 'vendor')
            ->where('is_verified', true)
            ->get();

        return view('admin.vendors.index', compact('pendingVendors', 'verifiedVendors'));
    }

    public function approve($id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);

        $vendor->update([
            'is_verified' => true
        ]);

        return redirect()->back()->with('success', 'Vendor berhasil diverifikasi!');
    }
    public function reject($id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);

        $vendor->update([
            'is_verified' => false
        ]);
    }
    public function destroy($id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        $vendor->delete();

        return redirect()->back()->with('success', 'Vendor berhasil dihapus!');
    }
}

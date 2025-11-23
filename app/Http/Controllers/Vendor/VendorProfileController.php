<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $profile = Auth::user()->vendorProfile;
        return view('vendor.profile.index', compact('profile'));
    }

    public function create()
    {
        if (Auth::user()->vendorProfile) {
            return redirect()->route('vendor.profile.edit')
                ->with('info', 'Anda sudah memiliki profil toko.');
        }
        return view('vendor.profile.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->vendorProfile) {
            return redirect()->route('vendor.profile.edit')
                ->with('error', 'Profil sudah ada. Silakan edit.');
        }

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // handle file upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('vendor_logos', 'public');
            $validated['logo'] = $path;
        }

        Auth::user()->vendorProfile()->create($validated);

        return redirect()->route('vendor.profile.index')
            ->with('success', 'Profil toko berhasil dibuat!');
    }

    public function edit()
    {
        $profile = Auth::user()->vendorProfile;

        if (!$profile) {
            return redirect()->route('vendor.profile.create')
                ->with('info', 'Silakan buat profil toko terlebih dahulu.');
        }

        return view('vendor.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Auth::user()->vendorProfile;

        if (!$profile) {
            return redirect()->route('vendor.profile.create');
        }

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // hapus file lama jika ada
            if ($profile->logo && Storage::disk('public')->exists($profile->logo)) {
                Storage::disk('public')->delete($profile->logo);
            }
            $path = $request->file('logo')->store('vendor_logos', 'public');
            $validated['logo'] = $path;
        }

        $profile->update($validated);

        return redirect()->route('vendor.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
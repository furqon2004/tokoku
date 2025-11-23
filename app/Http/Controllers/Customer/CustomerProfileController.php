<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CustomerProfileController extends Controller
{
    // Tampilkan profil
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('customer.profile.index', compact('user', 'profile'));
    }

    public function create()
    {
        if (Auth::user()->profile) {
            return redirect()->route('customer.profile.edit');
        }

        return view('customer.profile.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'photo' => 'nullable|image|max:2048',
            'city' => 'required',
            'province' => 'required'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
        }

        Auth::user()->profile()->create($data);

        return redirect()->route('customer.profile.index')
            ->with('success', 'Profil dibuat!');
    }

    public function edit()
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            return redirect()->route('customer.profile.create');
        }

        return view('customer.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'phone' => 'nullable',
            'address' => 'nullable',
            'photo' => 'nullable|image|max:2048',
            'city' => 'nullable',
            'province' => 'nullable'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
        }

        Auth::user()->profile()->updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return back()->with('success', 'Profil diperbarui!');
    }

    public function showChangePasswordForm()
    {
        return view('customer.profile.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        if (!\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $user->update([
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('customer.profile.index')->with('success', 'Password berhasil diperbarui.');
    }


    public function destroy()
    {
        Auth::user()->profile()->delete();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Profil dihapus');
    }
}

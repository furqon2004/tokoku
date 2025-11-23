@extends('layouts.vendor')

@section('content')

    <div class="bg-white shadow p-6 rounded">
        <h2 class="text-xl font-bold mb-4">Buat Profil Toko Vendor</h2>

        {{-- Session success/error handling --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form ini hanya untuk membuat profil baru --}}
        <form method="POST" action="{{ route('vendor.profile.store') }}"  enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="font-semibold">Nama Toko</label>
                <input type="text" name="store_name" value="{{ old('store_name') }}" required
                    class="border p-2 w-full rounded @error('store_name') border-red-500 @enderror">
                @error('store_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="font-semibold">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                    class="border p-2 w-full rounded @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="font-semibold">Alamat</label>
                <textarea name="address" required
                    class="border p-2 w-full rounded @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="font-semibold">logo</label>
                <input type="file" name="logo" accept="image/*"
                    class="border p-2 w-full rounded @error('logo') border-red-500 @enderror">
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG (max 2MB)</p>
            </div>


            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                Buat Profil
            </button>
        </form>
    </div>

@endsection
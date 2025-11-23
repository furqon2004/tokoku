@extends('layouts.vendor')

@section('content')

    <div class="bg-white shadow p-6 rounded">
        <h2 class="text-xl font-bold mb-4">Edit Profil Toko Vendor</h2>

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

        {{-- Form untuk edit profil --}}
        <form method="POST" action="{{ route('vendor.profile.update', $profile->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="font-semibold">Nama Toko</label>
                <input type="text" name="store_name" value="{{ old('store_name', $profile->store_name) }}" required
                    class="border p-2 w-full rounded @error('store_name') border-red-500 @enderror">
                @error('store_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="font-semibold">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required
                    class="border p-2 w-full rounded @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="font-semibold">Alamat</label>
                <textarea name="address" required
                    class="border p-2 w-full rounded @error('address') border-red-500 @enderror">{{ old('address', $profile->address) }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="font-semibold">Foto Toko</label>
                @if($profile->logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Foto Toko" class="w-32 h-32 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*" 
                    class="border p-2 w-full rounded @error('logo') border-red-500 @enderror">
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG (max 2MB)</p>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                    Update Profil
                </button>
                <a href="{{ route('vendor.profile.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection
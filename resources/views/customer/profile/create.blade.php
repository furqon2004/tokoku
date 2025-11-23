@extends('layouts.customer')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Buat Profil</h1>

            <form action="{{ route('customer.profile.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon *</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                        maxlength="15" required>
                    @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                    <textarea id="address" name="address" rows="4"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required>{{ old('address') }}</textarea>
                    @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">Kota *</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                            maxlength="100" required>
                        @error('city') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="province" class="block text-sm font-semibold text-gray-700 mb-2">Provinsi *</label>
                        <input type="text" id="province" name="province" value="{{ old('province') }}"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                            maxlength="100" required>
                        @error('province') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="photo" class="block text-sm font-semibold text-gray-700 mb-2">Foto Profil</label>
                    <input type="file" id="photo" name="photo" accept="image/*"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG, GIF, WEBP (Max: 2MB)</p>
                    @error('photo') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600 transition font-semibold flex-1">
                        ✅ Buat Profil
                    </button>
                    <a href="{{ route('customer.dashboard') }}"
                        class="bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition font-semibold flex-1 text-center">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
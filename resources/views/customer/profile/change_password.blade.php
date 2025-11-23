@extends('layouts.customer')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h1 class="text-3xl font-bold mb-6 text-gray-900"> Ganti Sandi</h1>

            <form action="{{ route('customer.password.update') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password Lama</label>
                    <input type="password" name="current_password" class="mt-1 block w-full border rounded-md p-2">
                    @error('current_password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password Baru</label>
                    <input type="password" name="password" class="mt-1 block w-full border rounded-md p-2">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="mt-1 block w-full border rounded-md p-2">
                </div>

                <button type="submit"
                    class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition font-semibold">
                    Ubah Password
                </button>
            </form>
        </div>
    </div>
@endsection
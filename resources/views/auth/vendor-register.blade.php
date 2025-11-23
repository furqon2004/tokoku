@extends('layouts.customer') {{-- Bisa diganti layout sesuai kebutuhan --}}

@section('content')
    <div class="max-w-md mx-auto mt-12 p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Daftar Vendor</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vendor.register.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Vendor --}}
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Vendor</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="mt-1 block w-full border rounded-md p-2" required>
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="mt-1 block w-full border rounded-md p-2" required>
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" class="mt-1 block w-full border rounded-md p-2" required>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="mt-1 block w-full border rounded-md p-2" required>
            </div>

            {{-- Logo / Foto Vendor --}}
            <div class="mb-4">
                <label for="logo" class="block text-sm font-medium text-gray-700">Logo Vendor (Opsional)</label>
                <input type="file" name="logo" id="logo" class="mt-1 block w-full">
            </div>

            {{-- Tombol Submit --}}
            <button type="submit"
                class="w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition font-semibold">
                Daftar sebagai Vendor
            </button>
        </form>


        <p class="text-center text-sm text-gray-500 mt-4">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-purple-600 hover:underline">Login</a>
        </p>
    </div>
@endsection
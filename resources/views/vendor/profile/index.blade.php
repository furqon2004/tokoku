
@extends('layouts.vendor')

@section('content')

    <div class="bg-white shadow p-6 rounded">

        <h2 class="text-xl font-bold mb-4">Profil Toko</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(!$profile)
            <p class="text-gray-600 mb-4">Profil belum dibuat.</p>
            <a href="{{ route('vendor.profile.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded">Buat Profil</a>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Foto Toko --}}
                <div class="md:col-span-1">
                    @if($profile->logo)
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Foto Toko" 
                            class="w-full h-64 object-cover rounded-lg shadow">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="text-gray-500">Tidak ada foto</span>
                        </div>
                    @endif
                </div>

                {{-- Informasi Profil --}}
                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 gap-4">
                        <p><strong class="inline-block w-32">Nama Toko:</strong> {{ $profile->store_name }}</p>
                        <p><strong class="inline-block w-32">No. HP:</strong> {{ $profile->phone }}</p>
                        <p><strong class="inline-block w-32">Email:</strong> {{ Auth::user()->email }}</p>
                        <div>
                            <strong class="block mb-1">Alamat:</strong>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ $profile->address }}</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t">
                        <a href="{{ route('vendor.profile.edit') }}"
                            class="inline-block bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition">
                            Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        @endif

    </div>
@endsection
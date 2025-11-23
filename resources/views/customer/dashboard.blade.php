@extends('layouts.customer')

@section('content')
        <div class="max-w-7xl mx-auto px-4 py-4">

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-purple-700">
                    Halo, {{ $user->name }}
                </h2>
            </div>
            {{-- JUDUL DAN LINK LIHAT SEMUA --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Product</h3>

                {{-- Link ke halaman semua produk (asumsi route ini sudah didefinisikan) --}}
                <a href="{{ route('customer.product.recommended') }}"
                    class="text-sm font-medium text-purple-700 hover:text-purple-900 transition">
                    Lihat Semua &raquo;
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach ($recommended as $p)
            {{-- TAMBAHKAN TAUTAN DETAIL DI SINI --}}
          {{-- TAMBAHKAN TAUTAN DETAIL DI SINI --}}
        <a href="{{ route('customer.products.show', $p->id) }}" class="block">
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden h-full">
                <img src="{{ asset('storage/' . $p->image) }}" class="w-full h-40 object-cover">

                <div class="p-3">
                    <p class="font-semibold text-sm line-clamp-2">{{ $p->name }}</p>

                    <p class="font-bold text-purple-700 mt-1">
                        Rp {{ number_format($p->price, 0, ',', '.') }}
                    </p>

                    <div class="flex items-center text-xs text-gray-500 mt-1">
                        <span class="ml-1">{{ $p->reviews_count ?? 0 }} terjual/direview</span>
                    </div>

                    <p class="text-xs text-gray-400 mt-1">
                        {{-- AKSES LOKASI DI SINI --}}
                        {{ $p->vendor->vendorProfile->address ?? 'Unknown City' }} 
                    </p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
        </div>
@endsection
@extends('layouts.customer')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="bg-white p-6 rounded-lg shadow-xl">
            <h1 class="text-3xl font-bold mb-6 text-gray-900">Detail Produk</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                {{-- KOLOM KIRI: Gambar & Ulasan --}}
                <div>
                    {{-- GAMBAR PRODUK --}}
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        class="w-full h-96 object-contain rounded-lg border">

                    {{-- ULASAN --}}
                    <div class="mt-6 p-4 border rounded-lg bg-gray-50">
                        <h4 class="text-lg font-semibold mb-2">Ulasan dan Rating</h4>

                        <p class="text-xl font-bold text-yellow-500">
                            {{ number_format($product->reviews_avg_rating ?? 0, 1) }} / 5
                        </p>
                        <p class="text-sm text-gray-500">{{ $product->reviews_count ?? 0 }} total ulasan</p>

                        {{-- TOMBOL ULASAN --}}
                        @if($hasPurchased)
                            <form action="{{ route('customer.review', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="mt-3 bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                                    Tulis Ulasan
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-gray-500 italic mt-3">
                                Beli produk ini dulu untuk menulis ulasan.
                            </p>
                        @endif

                        {{-- LIST ULASAN --}}
                        <div class="mt-6 space-y-4">
                            @forelse ($product->reviews as $review)
                                <div class="border p-4 rounded-lg bg-white">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="font-semibold text-gray-800">{{ $review->user->name }}</p>
                                        <p class="text-yellow-500 font-bold">{{ $review->rating }} ★</p>
                                    </div>

                                    <p class="text-gray-600 text-sm">{{ $review->comment }}</p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Ditulis pada: {{ $review->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-gray-500">Belum ada ulasan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: Detail Produk --}}
                <div>
                    {{-- NAMA PRODUK --}}
                    <h2 class="text-4xl font-extrabold text-purple-700 mb-2">{{ $product->name }}</h2>

                    {{-- HARGA --}}
                    <p class="text-5xl font-black text-red-600 mb-6">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    {{-- INFORMASI PENJUAL --}}
                    <div class="mb-6 p-4 border rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Informasi Penjual</h3>
                        <p class="text-gray-700">
                            Toko: {{ $product->vendor->vendorProfile->store_name ?? 'N/A' }}
                        </p>
                        <p class="text-gray-500 text-sm">
                            Lokasi: {{ $product->vendor->vendorProfile->address ?? 'Unknown' }}
                        </p>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Deskripsi Produk</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4 mt-4">

                        {{-- BELI SEKARANG --}}
                        <form action="{{ route('customer.orders.checkout', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full bg-purple-600 text-white text-lg font-semibold py-3 rounded-lg hover:bg-purple-700 transition">
                                Beli Sekarang
                            </button>
                        </form>

                        {{-- KERANJANG --}}
                        <form action="{{ route('customer.cart.store', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full border-2 border-purple-500 text-purple-500 text-lg font-semibold py-3 rounded-lg hover:bg-purple-600 hover:text-white transition">
                                Tambah ke Keranjang
                            </button>
                        </form>

                        {{-- WISHLIST --}}
                        <div class="flex-1">
                            @php
                                $isWishlisted = Auth::user() ? Auth::user()->wishlist->contains($product->id) : false;
                            @endphp

                            @if ($isWishlisted)
                                <form action="{{ route('customer.wishlist.destroy', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-red-200 text-red-800 text-lg font-semibold py-3 px-6 rounded-lg hover:bg-red-300 transition">
                                        ❌ Hapus Wishlist
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('customer.wishlist.store', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-gray-200 text-gray-800 text-lg font-semibold py-3 px-6 rounded-lg hover:bg-gray-300 transition">
                                        ❤️ Tambah Wishlist
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
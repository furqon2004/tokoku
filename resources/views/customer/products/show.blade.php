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
                                        {{-- ULASAN --}}
                                        <div class="mt-6 p-6 border rounded-lg bg-white shadow-sm">

                                            <h4 class="text-xl font-bold mb-4">Ulasan dan Rating</h4>

                                            <div class="flex items-start gap-6">

                                                {{-- Kolom Kiri : Rating --}}
                                                <div class="w-40 flex flex-col items-start">
                                                    <p class="text-3xl font-extrabold text-yellow-500 leading-none">
                                                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                                                        <span class="text-gray-700 text-xl font-semibold">/ 5</span>
                                                    </p>

                                                    <p class="text-sm text-gray-500 mt-1">
                                                        {{ $product->reviews_count ?? 0 }} total ulasan
                                                    </p>

                                                    @if($hasPurchased)
                                                        <a href="{{ route('customer.review.form', $product->id) }}"
                                                            class="mt-4 bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition">
                                                            Tulis Ulasan
                                                        </a>
                                                    @else
                                                        <p class="text-xs text-gray-500 italic mt-4">
                                                            Beli produk ini dulu untuk menulis ulasan.
                                                        </p>
                                                    @endif
                                                </div>

                                                {{-- Kolom Kanan : List Ulasan --}}
                                                <div class="flex-1">
                                                    @forelse ($product->reviews as $review)
                                                        <div class="border rounded-lg p-4 bg-gray-50 mb-4">
                                                            <div class="flex items-center justify-between mb-2">
                                                                <p class="font-semibold text-gray-800">{{ $review->user->name }}</p>

                                                                {{-- Rating Bintang --}}
                                                                <p class="text-yellow-500 font-bold">
                                                                    {{ $review->rating }} ★
                                                                </p>
                                                            </div>

                                                            <p class="text-sm text-gray-700">{{ $review->comment }}</p>

                                                            <p class="text-xs text-gray-400 mt-2">
                                                                {{ $review->created_at->format('d M Y') }}
                                                            </p>
                                                        </div>
                                                    @empty
                                                        <p class="text-gray-500 italic">Belum ada ulasan.</p>
                                                    @endforelse
                                                </div>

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

                                        <p class="text-gray-700 mt-2">
                                            Stok Tersedia:
                                            <span class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $product->stock ?? 0 }}
                                            </span>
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
                                                             Hapus 
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('customer.wishlist.store', $product->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="w-full bg-gray-200 text-gray-800 text-lg font-semibold py-3 px-6 rounded-lg hover:bg-gray-300 transition">
                                                            Wishlist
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
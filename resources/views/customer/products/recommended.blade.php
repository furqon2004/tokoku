@extends('layouts.customer')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-purple-700">product</h1>

        @if($recommended->isEmpty())
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4">
                <p class="font-bold">Belum ada produk rekomendasi saat ini.</p>
                <p>Coba lagi nanti atau lihat semua produk kami.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($recommended as $product)
                    <div class="bg-white border rounded-lg shadow p-4 flex flex-col">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-40 object-cover rounded mb-4">

                        <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                        <p class="font-bold text-purple-600 mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="text-sm text-gray-500 mb-2">
                            Toko: {{ $product->vendor->vendorProfile->store_name ?? 'N/A' }}
                        </p>

                        <div class="mt-auto space-y-2">
                            <a href="{{ route('customer.products.show', $product->id) }}"
                                class="block w-full text-center bg-purple-600 text-white py-2 rounded hover:bg-purple-700 transition">
                                Lihat Detail
                            </a>

                            <form action="{{ route('customer.cart.store', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600 transition">
                                    🛒 Tambah ke Keranjang
                                </button>
                            </form>

                            @php
                                $isWishlisted = Auth::user() ? Auth::user()->wishlist->contains($product->id) : false;
                            @endphp

                            @if($isWishlisted)
                                <form action="{{ route('customer.wishlist.destroy', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-red-200 text-red-800 py-2 rounded hover:bg-red-300 transition">
                                        ❌ Hapus Wishlist
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('customer.wishlist.store', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-gray-200 text-gray-800 py-2 rounded hover:bg-gray-300 transition">
                                        ❤️ Tambah Wishlist
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
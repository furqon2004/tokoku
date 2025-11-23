@extends('layouts.customer')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold mb-6 text-pink-600">❤️ Wishlist Anda</h1>

        @if (empty($wishlist))
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4">
                <p class="font-bold">Wishlist Kosong</p>
                <p>Tambahkan produk favorit Anda untuk melihatnya di sini.</p>
            </div>

            <a href="{{ route('customer.dashboard') }}"
                class="inline-block mt-4 px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                Belanja Produk
            </a>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($wishlist as $id => $item)
                    <div class="bg-white border rounded-lg shadow p-4">
                        <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-40 object-cover rounded">

                        <p class="font-semibold mt-2">{{ $item['name'] }}</p>
                        <p class="font-bold text-purple-600">
                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                        </p>

                        <form action="{{ route('customer.cart.store', $id) }}" method="POST">
                            @csrf
                            <button class="w-full bg-green-500 text-white py-1 rounded hover:bg-green-600">
                                🛒 Tambah ke Keranjang
                            </button>
                        </form>

                        <form action="{{ route('customer.wishlist.destroy', $id) }}" method="POST" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button class="w-full bg-red-500 text-white py-1 rounded hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
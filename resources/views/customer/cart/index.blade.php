@extends('layouts.customer') {{-- Asumsikan Anda menggunakan layout customer --}}

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 text-green-700">🛒 Keranjang Belanja</h1>

        @if ($cartItems->isEmpty())
            <div class="bg-gray-100 border-l-4 border-gray-500 text-gray-700 p-4" role="alert">
                <p class="font-bold">Keranjang Anda Kosong</p>
                <p>Saatnya menambahkan beberapa produk untuk mulai berbelanja!</p>
            </div>
            <div class="mt-4">
                <a href="{{ route('customer.dashboard') }}" class="text-purple-600 hover:text-purple-800 font-medium">&laquo; Lanjut Berbelanja</a>
            </div>
        @else
            <div class="space-y-6">
                @php $totalPrice = 0; @endphp

                @foreach ($cartItems as $item)
                    {{-- $item adalah objek Product yang ada di keranjang --}}
                    <div class="bg-white p-5 rounded-lg shadow flex items-center justify-between">

                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-20 h-20 object-cover rounded">

                            <div>
                                <h2 class="text-lg font-semibold">{{ $item->name }}</h2>
                                <p class="text-sm text-gray-500">Dari: {{ $item->vendor->vendorProfile->store_name ?? 'N/A' }}</p>
                                <p class="text-sm font-medium">Harga Satuan: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-6">

                            {{-- Kuantitas --}}
                            <div class="flex items-center space-x-2">
                                {{-- Kurangi quantity --}}
                                <form action="{{ route('customer.cart.update', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                </form>

                                <span class="px-3">{{ $item->pivot->quantity }}</span>

                                {{-- Tambah quantity --}}
                                <form action="{{ route('customer.cart.update', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                                </form>


                            </div>

                            {{-- Subtotal --}}
                            @php $subtotal = $item->price * $item->pivot->quantity; @endphp
                            <p class="text-xl font-bold text-green-600">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </p>

                            {{-- Hapus Item --}}
                            <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                    @php $totalPrice += $subtotal; @endphp
                @endforeach
            </div>

            <div class="mt-8 flex justify-end">
                <div class="w-full max-w-sm bg-white p-6 rounded-lg shadow-xl border">
                    <p class="text-xl font-bold mb-4">Total Belanja: <span class="text-2xl text-purple-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span></p>

                    {{-- Tautan ke Checkout --}}
                    <form action="{{ route('customer.cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                            Checkout Keranjang
                        </button>
                    </form>

                </div>
            </div>
        @endif
    </div>
@endsection
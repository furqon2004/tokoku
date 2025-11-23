@extends('layouts.customer')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-purple-700"> Konfirmasi Pembelian</h1>

        @if ($order && $order->items->count() > 0)
            <div class="bg-white p-6 rounded-lg shadow">

                {{-- Detail Produk --}}
                <h2 class="text-xl font-semibold mb-4">Detail Produk</h2>
                @foreach ($order->items as $item)
                    <div class="border p-4 mb-4 rounded bg-gray-50 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800">{{ $item->product->name }}</p>
                            <p class="text-sm">Kuantitas: {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-lg font-bold">Subtotal: Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</p>
                    </div>
                @endforeach

                {{-- Total --}}
                <div class="border-t pt-4 mt-4 text-right">
                    <p class="text-xl font-bold text-red-600">TOTAL: Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Alamat Pengiriman --}}
                <h2 class="text-xl font-semibold mb-4 mt-6">Alamat Pengiriman</h2>

                <form action="{{ route('customer.orders.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                    <div class="bg-white p-4 rounded-lg shadow mb-4">
                        <!-- Nama -->
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" class="mt-1 block w-full border rounded-md p-2"
                                value="{{ old('name', $userProfile->name ?? Auth::user()->name) }}">
                        </div>

                        <!-- Nomor HP -->
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Nomor HP</label>
                            <input type="text" name="phone" class="mt-1 block w-full border rounded-md p-2"
                                value="{{ old('phone', $userProfile->phone ?? '') }}">
                        </div>

                        <!-- Alamat Lengkap -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                            <textarea name="address" class="mt-1 block w-full border rounded-md p-2"
                                rows="3">{{ old('address', ($userProfile->address ?? '') . ', ' . ($userProfile->city ?? '') . ', ' . ($userProfile->province ?? '')) }}</textarea>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-purple-600 text-white font-bold py-3 rounded-lg hover:bg-purple-700 transition">
                        Lanjut ke Pembayaran
                    </button>
                </form>

            </div>
        @else
            <p class="text-red-500">Order kosong atau sudah kadaluarsa. Silakan ulangi proses dari detail produk.</p>
        @endif
    </div>
@endsection
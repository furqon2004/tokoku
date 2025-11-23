@extends('layouts.customer')

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-purple-700 mb-6">📦 Detail Order #{{ $order->id }}</h1>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold mb-2">Status Order:</h2>
            <p class="text-gray-800 font-bold">{{ ucfirst($order->status) }}</p>

            <h2 class="text-xl font-semibold mt-4 mb-2">Alamat Pengiriman:</h2>
            <p class="text-gray-700">{{ $order->address ?? '-' }}</p>

            <h2 class="text-xl font-semibold mt-4 mb-2">Tanggal Order:</h2>
            <p class="text-gray-700">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Daftar Produk</h2>

            <div class="space-y-4">
                @php $totalPrice = 0; @endphp
                @foreach($order->items as $item)
                    @php $subtotal = $item->price * $item->qty; @endphp
                    <div class="flex items-center justify-between border p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}"
                                class="w-20 h-20 object-cover rounded">
                            <div>
                                <p class="font-semibold">{{ $item->product->name }}</p>
                                <p class="text-gray-600">Qty: {{ $item->qty }}</p>
                            </div>
                        </div>
                        <p class="font-bold text-green-600">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    </div>
                    @php $totalPrice += $subtotal; @endphp
                @endforeach
            </div>

            <div class="mt-6 text-right">
                <p class="text-xl font-bold">Total Order: Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('customer.orders.index') }}"
                class="bg-purple-600 text-white px-6 py-3 rounded hover:bg-purple-700 transition font-semibold">
                ← Kembali ke Riwayat Order
            </a>
        </div>
    </div>
@endsection
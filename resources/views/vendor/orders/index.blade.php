@extends('layouts.vendor')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Daftar Order Masuk</h1>

        @if($orders->count() === 0)
            <div class="bg-yellow-100 text-yellow-700 p-4 rounded">
                Belum ada order untuk produk Anda.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-200 text-left">
                            <th class="p-2 border">Order ID</th>
                            <th class="p-2 border">Pembeli</th>
                            <th class="p-2 border">Item</th>
                            <th class="p-2 border">Total Harga</th>
                            <th class="p-2 border">Status</th>
                            <th class="p-2 border">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border">
                                {{-- ORDER ID --}}
                                <td class="p-2 border font-semibold">
                                    #{{ $order->id }}
                                </td>

                                {{-- PEMBELI --}}
                                <td class="p-2 border">
                                    {{ $order->user->name }}
                                    <br>
                                    <span class="text-gray-500 text-sm">{{ $order->user->email }}</span>
                                </td>

                                {{-- ITEM BARANG --}}
                                <td class="p-2 border">
                                    @foreach($order->items as $item)
                                        <div class="mb-2">
                                            <strong>{{ $item->product->name }}</strong>
                                            <br>
                                            Qty: {{ $item->qty }}
                                            <br>
                                            Harga: Rp{{ number_format($item->price, 0, ',', '.') }}
                                        </div>

                                        @if(!$loop->last)
                                            <hr class="my-2">
                                        @endif
                                    @endforeach
                                </td>

                                {{-- TOTAL HARGA --}}
                                <td class="p-2 border font-semibold">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="p-2 border">
                                    @if($order->status == 'pending')
                                        <span class="px-3 py-1 bg-yellow-200 text-yellow-700 rounded text-sm">Pending</span>
                                    @elseif($order->status == 'paid')
                                        <span class="px-3 py-1 bg-blue-200 text-blue-700 rounded text-sm">Dibayar</span>
                                    @elseif($order->status == 'completed')
                                        <span class="px-3 py-1 bg-green-200 text-green-700 rounded text-sm">Selesai</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="px-3 py-1 bg-red-200 text-red-700 rounded text-sm">Dibatalkan</span>
                                    @endif
                                </td>

                                {{-- TANGGAL --}}
                                <td class="p-2 border">
                                    {{ $order->created_at->format('d M Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
@extends('layouts.customer') {{-- Asumsikan Anda menggunakan layout customer --}}

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 text-purple-700">Riwayat Pesanan Anda</h1>

        @if ($orders->isEmpty())
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                <p class="font-bold">Belum Ada Pesanan</p>
                <p>Anda belum memiliki riwayat pesanan.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($orders as $order)
                    <div class="bg-white p-5 rounded-lg shadow hover:shadow-lg transition duration-200">
                        <div class="flex justify-between items-center border-b pb-3 mb-3">
                            <div>
                                <p class="text-sm text-gray-500">Nomor Pesanan</p>
                                <p class="font-semibold text-gray-800">#{{ $order->id }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Pesan</p>
                                <p class="font-semibold">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'shipped') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'delivered') bg-green-200 text-green-900
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-3 space-x-4">
                            <p class="text-lg font-bold">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

                            <div class="flex space-x-2">
                                {{-- Detail order --}}
                                <form action="{{ route('customer.orders.destroy', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus order ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                    class="text-purple-600 hover:text-purple-800 font-medium transition">
                                    Lihat Detail &raquo;
                                </a>


                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
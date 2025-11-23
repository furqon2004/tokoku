@extends('layouts.vendor')
@section('content')
    <div class="p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">Produk Saya</h1>
            <a href="{{ route('vendor.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah
                Produk</a>
        </div>


    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
            class="border p-2 rounded w-full">

        <button type="submit" class="bg-blue-600 text-white px-4 rounded">
            Cari
        </button>
    </form>


        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">NO</th>
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Harga</th>
                    <th class="p-2 border">Gambar</th>
                    <th class="p-2 border">Stok</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td class="p-2 border">{{ $loop->iteration }}</td>
                        <td class="p-2 border">{{ $product->name }}</td>
                        <td class="p-2 border">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="p-2 border">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded">
                            @else
                                <span class="text-gray-500">No Image</span>
                            @endif
                        </td>
                        <td class="p-2 border">{{ $product->stock }}</td>
                        <td>
                            @if($product->status === 'suspended')
                                <span class="bg-red-600 text-white px-2 py-1 rounded text-xs">Suspended</span>

                            @elseif($product->status === 'low_stock')
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Low Stock</span>

                            @else
                                <span class="bg-green-600 text-white px-2 py-1 rounded text-xs">Active</span>
                            @endif
                        </td>

                        <td class="p-2 border">
                            <a href="{{ route('vendor.products.edit', $product->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('vendor.products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-2" onclick="return confirm('Hapus produk?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <div class="mt-4">{{ $products->links() }}</div>
    </div>
@endsection
@extends('layouts.admin')

@section('content')
    <div class="p-6">

        <h2 class="text-2xl font-bold mb-6">Daftar Produk</h2>
        <form action="" class="mb-6 flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..." class="p-2 border rounded w-full">
            <button class="px-4 py-2 bg-purple-600 text-white rounded">Cari</button>
            @if(request('q'))
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded">Reset</a>
            @endif
        </form>

        <div class="bg-white p-4 rounded shadow">
            <table class="min-w-full border-collapse border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">NO</th>
                        <th class="border p-2">Nama</th>
                        <th class="border p-2">Vendor</th>
                        <th class="border p-2">Kategori</th>
                        <th class="border p-2">Slug</th>
                        <th class="border p-2">Gambar</th>
                        <th class="border p-2">Deskripsi</th>
                        <th class="border p-2">Harga</th>
                        <th class="border p-2">Stok</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $product->name }}</td>
                            <td class="border p-2">{{ $product->vendor->name ?? '-' }}</td>
                            <td class="border p-2">{{ $product->category->name ?? '-' }}</td>
                            <td class="border p-2">{{ $product->slug }}</td>
                            <td class="border p-2">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="h-12 w-12 object-cover rounded">
                                @else
                                    <span class="text-gray-400">No Image</span>
                                @endif
                            </td>
                            <td class="border p-2">{{ Str::limit($product->description, 50) }}</td>
                            <td class="border p-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="border p-2">{{ $product->stock }}</td>

                            <td class="border p-2">
                                @if($product->stock <= 0)
                                    <span class="text-red-600 font-semibold">kosong</span>
                                @else
                                    @php
                                        $statusColor = [
                                            'active' => 'text-green-600 font-semibold',
                                            'draf' => 'text-gray-500',
                                            'suspended' => 'text-red-600 font-semibold'
                                        ];
                                    @endphp

                                    <span class="{{ $statusColor[strtolower($product->status)] ?? '' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline" onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="border p-4 text-center text-gray-500">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $products->links() }}
        </div>

    </div>
@endsection
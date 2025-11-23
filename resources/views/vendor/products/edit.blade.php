@extends('layouts.vendor')
@section('content')
    <div class="p-4 max-w-xl mx-auto">
        <h1 class="text-xl font-bold mb-4">Edit Produk</h1>


        <form action="{{ route('vendor.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')


            <label>Kategori</label>
            <select name="category_id" class="border p-2 w-full mb-3">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>


            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" class="border p-2 w-full mb-3" required>


            <label>Harga</label>
            <input type="number" name="price" value="{{ $product->price }}" class="border p-2 w-full mb-3" required>


            <label>Stok</label>
            <input type="number" name="stock" value="{{ $product->stock }}" class="border p-2 w-full mb-3" required>


            <label>Deskripsi</label>
            <textarea name="description" class="border p-2 w-full mb-3">{{ $product->description }}</textarea>


            <label>Gambar Baru</label>
            <input type="file" name="image" class="border p-2 w-full mb-3">


            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover mb-3">
            @endif


            <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
@endsection
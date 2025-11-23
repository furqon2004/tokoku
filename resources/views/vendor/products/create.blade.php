@extends('layouts.vendor')
@section('content')
    <div class="p-4 max-w-xl mx-auto">
    <h1 class="text-xl font-bold mb-4">Tambah Produk</h1>


    <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    
    <label>Nama Produk</label>
    <input type="text" name="name" class="border p-2 w-full mb-3" required>
    <label>Kategori</label>
    <select name="category_id" class="border p-2 w-full mb-3">
    @foreach($categories as $c)
        <option value="{{ $c->id }}">{{ $c->name }}</option>
    @endforeach
    </select>
    <label>Harga</label>
    <input type="number" name="price" class="border p-2 w-full mb-3" required>
    <label>Stok</label>
    <input type="number" name="stock" class="border p-2 w-full mb-3" required>
    <label>Deskripsi</label>
    <textarea name="description" class="border p-2 w-full mb-3"></textarea>
    <label>Gambar</label>
    <input type="file" name="image" class="border p-2 w-full mb-3">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
    </div>
@endsection
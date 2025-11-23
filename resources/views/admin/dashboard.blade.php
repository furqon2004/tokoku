@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-4 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <p class="text-gray-600">Total Vendor</p>
        <h2 class="text-3xl font-bold">{{ $vendorCount }}</h2>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <p class="text-gray-600">Total Customer</p>
        <h2 class="text-3xl font-bold">{{ $customerCount }}</h2>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <p class="text-gray-600">Total Produk</p>
        <h2 class="text-3xl font-bold">{{ $productCount }}</h2>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <p class="text-gray-600">Total Kategori</p>
        <h2 class="text-3xl font-bold">{{ $categoryCount }}</h2>
    </div>

</div>
@endsection

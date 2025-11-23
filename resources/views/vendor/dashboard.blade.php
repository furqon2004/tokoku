@extends('layouts.vendor')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- Total Product --}}
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-gray-600 text-lg font-semibold">Total Produk</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalProducts }}</p>
        </div>

        {{-- Total Order --}}
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-gray-600 text-lg font-semibold">Total Order</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalOrders }}</p>
        </div>

        {{-- Total Pendapatan --}}
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-gray-600 text-lg font-semibold">Total Pendapatan</h3>
            <p class="text-3xl font-bold mt-2 text-green-600">
                Rp {{ number_format($totalEarnings, 0, ',', '.') }}
            </p>
        </div>

    </div>
@endsection
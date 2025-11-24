@extends('layouts.customer')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10">

        <div class="bg-white p-6 rounded-lg shadow-lg border">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Tulis Ulasan untuk {{ $product->name }}</h1>

            {{-- Alert --}}
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @elseif(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('customer.review', parameters: $product->id) }}" method="POST" class="space-y-6">
                @csrf

                {{-- RATING --}}
                <div>
                    <label class="block font-semibold mb-2">Rating</label>
                    <select name="rating" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Rating --</option>
                        <option value="5">5 - Sangat Bagus</option>
                        <option value="4">4 - Bagus</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Buruk</option>
                    </select>
                </div>

                {{-- REVIEW --}}
                <div>
                    <label class="block font-semibold mb-2">Ulasan (Opsional)</label>
                    <textarea name="comment" rows="5" class="w-full border rounded p-3"
                        placeholder="Tulis pengalaman Anda..."></textarea>
                </div>

                {{-- SUBMIT --}}
                <div>
                    <button type="submit"
                        class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
@extends('layouts.admin')

@section('title', 'Validasi Vendor')

@section('content')
    <div class="p-6">

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-2xl font-bold mb-6">Validasi Vendor</h1>
        <div class="mb-10">
            <h2 class="text-xl font-semibold mb-3">Menunggu Verifikasi</h2>

            @if($pendingVendors->isEmpty())
                <p class="text-gray-600">Tidak ada vendor yang menunggu verifikasi.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left">Nama</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingVendors as $vendor)
                                <tr class="border-t">
                                    <td class="p-3">{{ $vendor->name }}</td>
                                    <td class="p-3">{{ $vendor->email }}</td>
                                    <td class="p-3 flex gap-2">

                                        <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-purple-500 text-white px-3 py-2 rounded hover:bg-green-600">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-3">Vendor Terverifikasi</h2>

            @if($verifiedVendors->isEmpty())
                <p class="text-gray-600">Belum ada vendor yang terverifikasi.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left">Nama</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Status</th>
                                <th class="p-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($verifiedVendors as $vendor)
                                <tr class="border-t">
                                    <td class="p-3">{{ $vendor->name }}</td>
                                    <td class="p-3">{{ $vendor->email }}</td>
                                    <td class="p-3 text-green-600 font-semibold">Verified</td>
                                    <td class="p-3">

                                        {{-- Delete --}}
                                        <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
@endsection
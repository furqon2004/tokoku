@extends('layouts.customer')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Profil Saya</h1>

            @if ($profile)
                <div class="space-y-6">
                    <!-- Informasi Dasar -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Nama Pengguna</label>
                            <p class="text-lg text-gray-900">{{ Auth::user()->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Email</label>
                            <p class="text-lg text-gray-900">{{ Auth::user()->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Nomor Telepon</label>
                            <p class="text-lg text-gray-900">{{ $profile->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Kota</label>
                            <p class="text-lg text-gray-900">{{ $profile->city ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Provinsi</label>
                            <p class="text-lg text-gray-900">{{ $profile->province ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <p class="text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $profile->address ?? '-' }}</p>
                    </div>

                    <!-- Foto Profil -->
                    @if ($profile->photo)
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Profil</label>
                            <img src="{{ asset('storage/' . $profile->photo) }}" alt="Profile Photo"
                                class="w-32 h-32 rounded-lg object-cover border">
                        </div>
                    @endif

                    <!-- Tombol Aksi -->
                    <div class="flex gap-4 mt-8">
                        <a href="{{ route('customer.profile.edit') }}"
                            class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition font-semibold">
                            ✏️ Edit Profil
                        </a>
                        <a href="{{ route('customer.password.change') }}"
                            class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition font-semibold">
                            🔒 Ganti Sandi
                        </a>
                        <form action="{{ route('customer.profile.delete') }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus profil?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition font-semibold">
                                🗑️ Hapus Profil
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 mb-6">Anda belum membuat profil. Silakan buat profil terlebih dahulu.</p>
                    <a href="{{ route('customer.profile.create') }}"
                        class="bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600 transition font-semibold">
                        ➕ Buat Profil
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
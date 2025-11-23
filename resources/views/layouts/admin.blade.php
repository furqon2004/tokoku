<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow min-h-screen p-6">
            <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>

            <ul class="space-y-3">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="block py-2 px-3 hover:bg-gray-100 rounded">Dashboard</a></li>
                <li><a href="{{ route('admin.categories.index') }}"
                        class="block py-2 px-3 hover:bg-gray-100 rounded">Kategori</a></li>
                <li><a href="{{ route('admin.vendors.index') }}"
                        class="block py-2 px-3 hover:bg-gray-100 rounded">Validasi Vendor</a></li>
                <li><a href="{{ route('admin.products.index') }}"
                        class="block py-2 px-3 hover:bg-gray-100 rounded">Produk</a></li>
                <li><a href="{{ route('logout') }}" class="block py-2 px-3 text-red-600"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                </li>
            </ul>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>
        </aside>

        {{-- Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</body>

</html>
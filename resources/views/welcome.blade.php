<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Tamu - Tokoku</title>
    @vite('resources/css/app.css')
</head>

<body class="antialiased bg-gray-50 dark:bg-gray-900 min-h-screen">

    <header class="bg-purple-600 text-white py-4 shadow">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Tokoku</h1>
            <div class="flex gap-4">
                <a href="{{ route('login') }}"
                    class="px-4 py-2 bg-white text-purple-600 rounded hover:bg-gray-100 transition">Login</a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 bg-white text-purple-600 rounded hover:bg-gray-100 transition">Register</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6 lg:p-8">
        <h2 class="text-2xl font-bold text-purple-700 mb-4">Selamat Datang, Tamu!</h2>
        <p class="mb-6 text-gray-600 dark:text-gray-300">Silakan login untuk mengakses fitur penuh Tokoku, termasuk
            melihat pesanan, wishlist, dan profil Anda.</p>

        

        <!-- Contoh Produk Recommended ala Tokopedia -->
        <section class="mt-10">
            <h3 class="text-xl font-bold text-purple-700 mb-4">Produk Recommended</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @for ($i = 0; $i < 6; $i++)
                    <a href="{{ route('login') }}"
                        class="block bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden cursor-pointer">
                        <div class="w-full h-32 bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
                            Produk
                        </div>
                        <div class="p-2">
                            <p class="text-sm font-semibold text-purple-700 line-clamp-2">Nama Produk</p>
                            <p class="text-sm font-bold text-purple-600 mt-1">Rp 0</p>
                        </div>
                    </a>
                @endfor
            </div>
        </section>
    </main>

</body>

</html>
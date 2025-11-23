<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Customer Dashboard' }}</title>

    {{-- Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>

</head>

<body class="bg-gray-100">

    {{-- HEADER --}}
    <header class="bg-purple-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- LOGO --}}
            <div class="flex items-center space-x-2">
                <a href="{{ route('customer.dashboard') }}"> <span class="text-2xl font-bold">TOKOUNGU</span></a>
                
            </div>

            {{-- SEARCH BAR --}}
            <div class="flex-1 mx-10">
                <form action="{{ route('customer.dashboard') }}" method="GET">
                    <input type="text" name="q" placeholder="Cari Produk..."
                        value="{{ request('q') }}" 
                        class="w-full px-4 py-2 rounded-lg text-black border focus:ring-2 focus:ring-purple-300">
                </form>
            </div>

            {{-- RIGHT MENU --}}
            <div class="flex items-center space-x-6 text-white">

                <a href="{{ route('customer.cart.index') }}" class="hover:text-gray-200">
                     Keranjang
                </a>
                <a href="{{ route('customer.wishlist.index') }}" class="hover:text-gray-200">
                     Wishlist
                </a>
                <a href="{{ route('customer.orders.index') }}" class="hover:text-gray-200">
                     Riwayat
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-2">
                        <img src="{{ Auth::user()->profile && Auth::user()->profile->photo
                            ? asset('storage/' . Auth::user()->profile->photo)
                            : asset('default-avatar.png') }}" alt="Profile Photo" class="w-8 h-8 rounded-full object-cover">
                        <span>{{ Auth::user()->name }}</span>
                    </button>
                
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 bg-white text-black shadow rounded mt-2 w-48 z-50">
                        <a href="{{ route('customer.profile.index') }}" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
                
                        {{-- Daftar Vendor --}}
                        <a href="{{ route('vendor.register') }}" class="block px-4 py-2 hover:bg-gray-100">Daftar Vendor</a>
                
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>



            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto mt-6 px-4 pb-10">
         @yield('content')
    </main>

</body>

</html>

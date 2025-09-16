<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <!-- Updated to use Inter font for consistency -->
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<!-- Clean black and white theme for welcome page -->
<body class="bg-white text-black flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <!-- Clean black and white navigation buttons -->
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-6 py-2 border-2 border-black rounded-xl text-sm font-medium text-black hover:bg-gray-50 transition-all duration-200">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-6 py-2 border-2 border-black rounded-xl text-sm font-medium text-black hover:bg-gray-50 transition-all duration-200">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-block px-6 py-2 bg-black border-2 border-black rounded-xl text-sm font-medium text-white hover:bg-gray-800 transition-all duration-200">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <div class="w-full max-w-6xl mt-6">
        <main class="px-4">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
                @forelse($products as $product)
                    @if(($product->status_barang) === 'Baik')
                        <!-- Clean black and white product cards -->
                        <div class="max-w-sm bg-white border-2 border-black rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                            @if($product->gambar_barang)
                                <img src="{{ asset('storage/'.$product->gambar_barang) }}" 
                                    class="w-full h-48 object-cover rounded-t-xl border-b-2 border-black" 
                                    alt="{{ $product->nama_barang }}">
                            @else
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center rounded-t-xl border-b-2 border-black">
                                    <span class="text-gray-500 text-sm font-medium">No Image</span>
                                </div>
                            @endif  

                            <div class="p-6">
                                <h5 class="text-lg font-bold text-black mb-3">
                                    {{ $product->nama_barang }}
                                </h5>
                                <p class="text-sm text-gray-600 mb-2">
                                    <span class="font-semibold text-black">Jumlah:</span> {{ $product->jumlah_barang }}
                                </p>
                                <p class="text-sm text-gray-600 mb-4">
                                    <span class="font-semibold text-black">Kondisi:</span> {{ $product->status_barang }}
                                </p>

                                <a href="{{ route('form.create') }}" 
                                    class="w-full inline-block text-center px-4 py-3 bg-black text-white rounded-xl font-semibold shadow-sm hover:bg-gray-800 transition-all duration-200">
                                    + Pinjem
                                </a>
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="text-gray-600 font-medium">Belum ada produk tersedia.</p>
                @endforelse
            </div>
        </main>
    </div>
</body>
</html>

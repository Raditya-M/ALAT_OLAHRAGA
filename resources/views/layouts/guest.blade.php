<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <!-- Updated to use Inter font for better typography -->
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <!-- Enhanced black and white theme with improved contrast and modern styling -->
    <body class="font-sans text-gray-900 antialiased bg-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-12 sm:pt-0 bg-white">
            <div class="mb-10">
                <a href="/" class="block group">
                    <x-application-logo class="w-20 h-20 fill-current text-black hover:text-gray-700 transition-all duration-300 group-hover:scale-105" />
                </a>
            </div>

            <!-- Enhanced card with clean black and white styling -->
            <div class="w-full sm:max-w-md px-10 py-12 bg-white border-2 border-black shadow-2xl overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

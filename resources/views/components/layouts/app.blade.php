<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name', 'NexStore - Premium Electronics & Fashion') }}</title>
        <meta name="description" content="{{ $description ?? 'Premium destination for high-quality electronics, fashion, and accessories. Experience the best shopping journey with NexStore.' }}">
        
        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $title ?? config('app.name', 'NexStore') }}">
        <meta property="og:description" content="{{ $description ?? 'Premium destination for high-quality electronics, fashion, and accessories.' }}">
        <meta property="og:image" content="{{ url('images/og-image.jpg') }}">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:title" content="{{ $title ?? config('app.name', 'NexStore') }}">
        <meta property="twitter:description" content="{{ $description ?? 'Premium destination for high-quality electronics, fashion, and accessories.' }}">
        
        <!-- Fonts & Styles -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @livewireStyles
    </head>
    <body class="bg-gray-50 text-gray-900 font-sans antialiased text-base min-h-screen flex flex-col">
        <!-- Navbar -->
        @livewire('partials.navbar')

        <!-- Main Content -->
        <main class="flex-grow pb-12">
            {{ $slot }}
        </main>

        <!-- Footer -->
        @include('partials.footer')

        @livewireScripts
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hotwheels Collector') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .hc-breeze-nav .hc-top-link { color: rgba(255, 255, 255, 0.85) !important; }
            .hc-breeze-nav .hc-top-link:hover { color: #CFEAE0 !important; }
            .hc-breeze-nav .border-indigo-400 { border-color: #5B91A3 !important; color: #CFEAE0 !important; }
            .hc-page-bg { background-color: #CFEAE0; }
            .hc-page-header { background-color: #ffffff; border-bottom: 2px solid #5B91A3; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen hc-page-bg">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="shadow hc-page-header">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

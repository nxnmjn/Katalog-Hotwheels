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
            .hc-guest-bg { background-color: #CFEAE0; }
            .hc-guest-card { border-top: 4px solid #2F4A63; }
            .hc-guest-card button[type="submit"] { background-color: #2F4A63 !important; }
            .hc-guest-card button[type="submit"]:hover { background-color: #131B2B !important; }
        </style>
    </head>
    <body class="font-sans antialiased" style="color: #131B2B;">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 hc-guest-bg">
            <div>
                <a href="/" class="text-2xl font-bold tracking-tight" style="color: #131B2B;">
                    Hotwheels Collector
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg hc-guest-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

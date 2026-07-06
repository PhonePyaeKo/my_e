<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Ecommerce Dashboard') }}</title>

        @if (isset($settings['favicon']))
            <link rel="icon" type="image/png" href="{{ asset($settings['favicon']) }}">
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @if (isset($settings['default_bg_color']))
            <style>
                :root {
                    --default-background: {{ $settings['default_bg_color'] }};
                }
            </style>
        @endif
    </head>

    <body class="h-full font-space-grotesk bg-gray-50 text-gray-900">
        <div class="min-h-screen flex flex-col">
            <main class="flex-1 flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
                <div class="w-full max-w-md">
                    @yield('content')
                </div>
            </main>
        </div>
        @yield('scripts')
    </body>
</html>


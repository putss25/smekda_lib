<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'E-Library SMEKDA') }}</title>
        <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

            <div class="mb-8 text-center">
                <a href="/" class="flex flex-col items-center gap-2">
                    <span class="text-3xl font-black text-slate-800 tracking-tighter uppercase">
                        SMEKDA <span class="text-orange-600">Library</span>
                    </span>
                    <div class="h-1 w-12 bg-orange-600 rounded-full"></div>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

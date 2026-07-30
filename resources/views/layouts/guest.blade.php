<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RS Medika Online') }}</title>

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- FontAwesome 6 -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans text-slate-800 antialiased bg-slate-50/70 min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 selection:bg-teal-100 selection:text-teal-900">
        <div class="w-full sm:max-w-md space-y-6">
            <!-- Brand Logo -->
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-teal-600 flex items-center justify-center text-white font-bold text-xl shadow-sm group-hover:bg-teal-700 transition-colors">
                        <i class="fa-solid fa-hospital-user"></i>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-slate-900">
                        RS Medika <span class="text-teal-600 font-extrabold">Online</span>
                    </span>
                </a>
            </div>

            <!-- Card Body -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-8 shadow-sm space-y-6">
                {{ $slot }}
            </div>

            <!-- Footer links -->
            <div class="text-center text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-teal-600 font-medium transition-colors">← Kembali ke Beranda Utama</a>
            </div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    {{-- Success Message - Exact Match to Meditation Style --}}
                    @if(session('success'))
                        <div id="status-alert" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center font-bold shadow-sm transition-all duration-500">
                            <i class="bi bi-check-circle-fill mr-2 text-lg"></i> 
                            <span class="uppercase tracking-wide text-sm">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Error Message - Exact Match to Meditation Style --}}
                    @if(session('error'))
                        <div id="status-alert" class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl flex items-center font-bold shadow-sm transition-all duration-500">
                            <i class="bi bi-exclamation-triangle-fill mr-2 text-lg"></i> 
                            <span class="uppercase tracking-wide text-sm">{{ session('error') }}</span>
                        </div>
                    @endif
                </div>

                {{ $slot }}
            </main>
        </div>

        <script>
            setTimeout(function() {
                let alert = document.getElementById('status-alert');
                if (alert) {
                    alert.style.opacity = "0";
                    alert.style.transform = "translateY(-10px)";
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
    </body>
</html>
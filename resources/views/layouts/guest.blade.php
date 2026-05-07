<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased selection:bg-emerald-500 selection:text-white">

<div class="min-h-screen flex flex-col items-center justify-center py-12 px-6 bg-slate-50 dark:bg-gray-950 relative overflow-x-hidden">
    
    {{-- Decorative Background --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-40 dark:opacity-20">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-emerald-200 blur-[120px] rounded-full"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-slate-200 blur-[120px] rounded-full"></div>
    </div>

    

    {{-- Card --}}
    <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white dark:bg-gray-800 shadow-[0_20px_50px_rgba(0,0,0,0.05)] dark:shadow-none border border-white dark:border-gray-700 sm:rounded-[3rem] z-10">
        <div class="mb-8 flex justify-center">
            <a href="/">
                <div class="w-20 h-20 bg-white dark:bg-gray-900 rounded-full overflow-hidden shadow-xl shadow-emerald-500/10 flex items-center justify-center border border-emerald-50 dark:border-gray-700 transition-transform hover:scale-110 duration-500">
                    <img src="{{ asset('logo/black_logo_2.png') }}" class="w-full h-full object-cover rounded-full">
                </div>
            </a>
        </div>
        {{ $slot }}
    </div>

    {{-- Footer --}}
    <div class="mt-8 z-10 pb-4">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} {{ config('app.name') }} Panel
        </p>
    </div>

</div>

</body>
</html>
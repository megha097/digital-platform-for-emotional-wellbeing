<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Emotional Well-Being')</title>

    {{-- Added app.js here to make sure Alpine.js works exactly like your other files --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800|outfit:700,800,900" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { 
            font-family: 'Figtree', sans-serif; 
        }
        h1, h2, h3, .nav-font { 
            font-family: 'Outfit', sans-serif; 
        }
    </style>
</head>

{{-- Added x-data here, just like your navigation.blade.php --}}
<body class="bg-[#f0f9f4] text-slate-800 antialiased" x-data="{ open: false }">

<header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-emerald-100 shadow-sm">

    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-full overflow-hidden">
                <img src="{{ asset('logo/black_logo_2.png') }}" class="w-full h-full object-cover">
            </div>
            <h1 class="text-2xl font-black tracking-tight text-emerald-950">
                Emotional <span class="text-emerald-500">Well-Being</span>
            </h1>
        </div>

        {{-- Desktop Menu: Hidden on mobile (hidden lg:flex) --}}
        <div class="hidden lg:flex items-center gap-10">
            <nav>
                <ul class="flex items-center gap-8 text-[13px] font-extrabold uppercase tracking-[0.12em] nav-font">
                    <li>
                        <a href="/" class="group flex items-center gap-2 text-slate-400 hover:text-emerald-600 transition-all duration-300">
                            <i class="fa-solid fa-house text-[10px] opacity-0 group-hover:opacity-100 transition-all"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="/about" class="group flex items-center gap-2 text-slate-400 hover:text-emerald-600 transition-all duration-300">
                            <i class="fa-solid fa-seedling text-[10px] opacity-0 group-hover:opacity-100 transition-all"></i>
                            About
                        </a>
                    </li>
                    <li>
                        <a href="/meditation-tips" class="group flex items-center gap-2 text-slate-400 hover:text-emerald-600 transition-all duration-300">
                            <i class="fa-solid fa-yin-yang text-[10px] opacity-0 group-hover:opacity-100 transition-all"></i>
                            Meditation Tips
                        </a>
                    </li>
                    <li>
                        <a href="/contact" class="group flex items-center gap-2 text-slate-400 hover:text-emerald-600 transition-all duration-300">
                            <i class="fa-solid fa-paper-plane text-[10px] opacity-0 group-hover:opacity-100 transition-all"></i>
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="flex items-center gap-6 border-l border-emerald-50 pl-8">
                <a href="{{ route('login') }}"
                   class="text-slate-500 hover:text-emerald-600 font-bold text-sm uppercase tracking-widest transition-colors nav-font">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-emerald-600 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-[0.15em] shadow-xl shadow-emerald-100 hover:bg-emerald-700 hover:scale-105 active:scale-95 transition-all duration-200 nav-font">
                    Get Started
                </a>
            </div>
        </div>

        {{-- Responsive Area: The Hamburger Button (Uses same logic as your navigation file) --}}
        <div class="flex items-center lg:hidden">
            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-emerald-600 hover:bg-emerald-50 transition">
                <svg class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Responsive Area: The Mobile Menu Panel (Same transitions as navigation.blade.php) --}}
    <div :class="{'block': open, 'hidden': ! open}" 
         x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="hidden lg:hidden bg-white border-t border-emerald-50 shadow-inner">
        <div class="p-6 space-y-4">
            <nav>
                <ul class="space-y-4 text-sm font-bold uppercase tracking-widest nav-font">
                    <li><a href="/" class="block text-slate-600 hover:text-emerald-600 transition-colors">Home</a></li>
                    <li><a href="/about" class="block text-slate-600 hover:text-emerald-600 transition-colors">About</a></li>
                    <li><a href="/meditation-tips" class="block text-slate-600 hover:text-emerald-600 transition-colors">Meditation Tips</a></li>
                    <li><a href="/contact" class="block text-slate-600 hover:text-emerald-600 transition-colors">Contact</a></li>
                </ul>
            </nav>
            <div class="pt-4 border-t border-emerald-50 flex flex-col gap-3">
                {{-- Updated Login link with hover color effect below --}}
                <a href="{{ route('login') }}" class="text-slate-500 hover:text-emerald-600 font-bold uppercase tracking-widest text-xs transition-colors">Login</a>
                <a href="{{ route('register') }}" class="bg-emerald-600 text-white text-center py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-50">Get Started</a>
            </div>
        </div>
    </div>

</header>

<main class="min-h-screen">
    @yield('content')
</main>

<footer class="bg-white border-t border-emerald-50 py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col items-center justify-center gap-6">
            <div class="flex items-center gap-3 opacity-50 grayscale hover:grayscale-0 transition-all cursor-default">
                <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-leaf text-white text-xs"></i>
                </div>
                <span class="nav-font font-black uppercase tracking-tighter text-emerald-950">Emotional Well-Being</span>
            </div>
            <div class="h-px w-16 bg-emerald-100"></div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">
                © {{ date('Y') }} All Rights Reserved
            </p>
        </div>
    </div>
</footer>

</body>
</html>
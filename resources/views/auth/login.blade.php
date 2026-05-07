<x-guest-layout>
    {{-- CSS for the smooth entry --}}
    <style>
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-form {
            animation: fade-up 0.5s ease-out forwards;
        }
    </style>

    <div class="animate-form">
        {{-- Header inside the card --}}
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black text-emerald-950 tracking-tight">Welcome back</h2>
            <p class="text-slate-500 text-base font-medium mt-2">Continue your journey to meditation</p>
        </div>

        <x-auth-session-status class="mb-6 p-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-emerald-700 text-sm font-medium" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Email address</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <i class="bi bi-envelope-fill text-lg"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="Enter your email">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 ml-1 font-medium" />
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <i class="bi bi-shield-lock-fill text-lg"></i>
                    </span>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="••••••••">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 ml-1 font-medium" />
            </div>

            <div class="flex items-center justify-between px-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 transition-all cursor-pointer" name="remember">
                    <span class="ms-2 text-sm font-bold text-slate-500 group-hover:text-emerald-700 transition-colors">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-bold text-emerald-600 hover:text-emerald-700 transition-colors" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            {{-- Login Button --}}
            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 text-base">
                    {{ __('Sign in') }}
                </button>
            </div>

            {{-- Footer Link --}}
            <div class="text-center mt-8 pt-6 border-t border-slate-100">
                <p class="text-sm text-slate-500 font-medium">
                    New to the journey? 
                    <a href="{{ route('register') }}" class="text-emerald-600 font-black hover:text-emerald-700 transition-colors ml-1">Create account</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
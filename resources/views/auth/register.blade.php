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
            <h2 class="text-3xl font-black text-emerald-950 tracking-tight">Begin your journey</h2>
            <p class="text-slate-500 text-base font-medium mt-2">Create your account for meditation</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Full name</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <i class="bi bi-person-fill text-lg"></i>
                    </span>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="Enter your name">
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2 ml-1 font-medium" />
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Email address</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <i class="bi bi-envelope-fill text-lg"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="name@example.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 ml-1 font-medium" />
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <i class="bi bi-shield-lock-fill text-lg"></i>
                    </span>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="Create a password">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 ml-1 font-medium" />
            </div>

            {{-- FIXED SECTION --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-emerald-900 mb-2 ml-1">Confirm password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-emerald-500 transition-colors z-20">
                        <i class="bi bi-check2-circle text-lg font-bold"></i>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-300 outline-none" 
                        placeholder="Repeat password">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 ml-1 font-medium" />
            </div>

            {{-- Register Button --}}
            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 text-base">
                    {{ __('Create account') }}
                </button>
            </div>

            {{-- Footer Link --}}
            <div class="text-center mt-8 pt-6 border-t border-slate-100">
                <p class="text-sm text-slate-500 font-medium">
                    Already part of the journey? 
                    <a href="{{ route('login') }}" class="text-emerald-600 font-black hover:text-emerald-700 transition-colors ml-1">Sign in</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
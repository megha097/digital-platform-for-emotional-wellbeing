<section class="space-y-8">
    <header>
        <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tighter">
            {{ __('Profile information') }}
        </h2>

        <p class="mt-2 text-base font-bold text-slate-500 dark:text-slate-400 leading-relaxed">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('patch')

        {{-- Name Input --}}
        <div class="space-y-2">
            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Name
            </label>
            <input 
                id="name" 
                name="name" 
                type="text" 
                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold outline-none" 
                value="{{ old('name', $user->name) }}" 
                required 
                autofocus 
                autocomplete="name" 
            />
            <x-input-error class="mt-2 ml-1" :messages="$errors->get('name')" />
        </div>

        {{-- Email Input --}}
        <div class="space-y-2">
            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Email
            </label>
            <input 
                id="email" 
                name="email" 
                type="email" 
                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold outline-none" 
                value="{{ old('email', $user->email) }}" 
                required 
                autocomplete="username" 
            />
            <x-input-error class="mt-2 ml-1" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="bg-amber-50 dark:bg-amber-900/10 p-4 rounded-2xl mt-4 border border-amber-100 dark:border-amber-900/30">
                    <p class="text-sm font-bold text-amber-800 dark:text-amber-400">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="ml-2 underline hover:text-amber-900 dark:hover:text-amber-200 transition-colors">
                            {{ __('Re-send verification email') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-black text-xs uppercase tracking-widest text-emerald-600 dark:text-emerald-400">
                            {{ __('Verification link sent.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" 
                class="w-full md:w-auto px-12 py-4 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1 tracking-widest text-sm">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
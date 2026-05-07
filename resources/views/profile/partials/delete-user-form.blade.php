<section class="space-y-8">
    <header>
        <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tighter">
            {{ __('Delete account') }}
        </h2>

        <p class="mt-2 text-base font-bold text-slate-500 dark:text-slate-400 leading-relaxed">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button 
        x-data="" 
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-10 py-4 bg-red-500 text-white font-black rounded-2xl hover:bg-red-600 transition-all shadow-lg shadow-red-100 transform hover:-translate-y-1 tracking-widest text-xs uppercase"
    >
        {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 md:p-12 bg-white dark:bg-gray-900 rounded-[2.5rem]">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center">
                <svg class="w-8 h-8 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-4 text-base font-bold text-slate-500 dark:text-slate-400 leading-relaxed">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-8 space-y-2">
                <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest uppercase">
                    {{ __('Confirm with Password') }}
                </label>

                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    class="w-full md:w-3/4 p-4 bg-slate-50 dark:bg-gray-800 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-red-500 focus:border-red-500 transition-all font-bold outline-none" 
                    placeholder="{{ __('Enter your password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 ml-1" />
            </div>

            <div class="mt-10 flex flex-col md:flex-row justify-end gap-4">
                <button 
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-10 py-4 bg-slate-100 text-slate-600 font-black rounded-2xl hover:bg-slate-200 transition-all tracking-widest text-xs uppercase text-center"
                >
                    {{ __('Cancel') }}
                </button>

                <button 
                    type="submit"
                    class="px-10 py-4 bg-red-600 text-white font-black rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-200 transform hover:-translate-y-1 tracking-widest text-xs uppercase text-center"
                >
                    {{ __('Permanently Delete') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
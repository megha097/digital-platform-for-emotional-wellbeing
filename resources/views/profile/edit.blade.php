<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-person-circle text-emerald-500 mr-3 text-3xl"></i> {{ __('Profile Settings') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Manage your personal presence and security.</p>
            </div>
            
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- Profile Information Section --}}
            <div class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all hover:shadow-2xl hover:shadow-emerald-100/20">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password Section --}}
            <div class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all hover:shadow-2xl hover:shadow-emerald-100/20">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Delete Account Section - Fixed to match the cards above perfectly --}}
            <div class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all hover:shadow-2xl hover:shadow-emerald-100/20">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter flex items-center">
                    <svg class="w-8 h-8 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    {{ __('Session Details') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Take a moment for yourself and follow the guidance below.</p>
            </div>

            <a href="{{ route('meditation.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Meditation Practice
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/60 overflow-hidden border border-white dark:border-gray-700">

                <div class="grid grid-cols-1 lg:grid-cols-12">

                    <div class="lg:col-span-4 p-6 md:p-10 bg-slate-50/50 dark:bg-gray-900/50 border-r border-slate-100 dark:border-gray-700">
                        <div class="mb-6">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-black tracking-widest rounded-lg">
                                {{ $meditation->type }}
                            </span>
                            <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white mt-3 leading-tight tracking-tighter break-words">
                                {{ $meditation->title }}
                            </h1>
                        </div>

                        <div class="space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white dark:bg-gray-800 shadow-sm flex items-center justify-center text-emerald-500 border border-slate-100 dark:border-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-400 tracking-widest leading-none mb-1">Duration</p>
                                    <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $meditation->duration }} Mins</p>
                                </div>
                            </div>

                            <hr class="border-slate-200 dark:border-gray-700">

                            <div>
                                <label class="flex items-center text-sm font-black text-slate-900 dark:text-white mb-2 tracking-widest">
                                    <svg class="w-3.5 h-3.5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                    The Essence
                                </label>
                                {{-- REMOVED: italic class --}}
                                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed font-bold">
                                    {{ $meditation->description }}
                                </p>
                            </div>
                        </div>

                        @if($meditation->image)
                        <div class="mt-8">
                             <img src="{{ asset('meditations/'.$meditation->image) }}" class="w-full h-48 object-cover rounded-[1.5rem] shadow-md border-2 border-white dark:border-gray-700 hover:grayscale-0 transition-all duration-700">
                        </div>
                        @endif
                    </div>

                    <div class="lg:col-span-8 p-8 md:p-12 bg-white dark:bg-gray-800">

                        <div class="mb-10">
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-white mb-6 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                Guided Steps
                            </label>
                            <div class="prose dark:prose-invert max-w-none">
                                {{-- REMOVED: italic class --}}
                                <p class="whitespace-pre-line text-slate-700 dark:text-slate-300 font-bold leading-extra-relaxed bg-slate-50 dark:bg-gray-900/50 p-6 rounded-3xl border-l-4 border-emerald-500 text-sm md:text-base">
                                    {{ $meditation->steps }}
                                </p>
                            </div>
                        </div>

                        @if($meditation->video_url)
                        <div>
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-white mb-4 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                Practice Video
                            </label>
                            <div class="rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white dark:border-gray-700">
                                <iframe width="100%" height="350"
                                    src="{{ preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $meditation->video_url, $m) ? 'https://www.youtube.com/embed/'.$m[1] : '' }}"
                                    frameborder="0"
                                    class="w-full aspect-video"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('meditation.edit', $meditation->id) }}" class="px-12 py-4 bg-emerald-500 text-white text-sm font-black tracking-widest rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1">
                    Modify Session
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
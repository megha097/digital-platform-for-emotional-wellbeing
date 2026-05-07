<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-headphones text-emerald-500 mr-2"></i> {{ __('Guided Meditations') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Immerse yourself in professional guided sessions.</p>
            </div>

            {{-- FIXED: Back button pushed to the far right within the header flex --}}
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($meditations->count() > 0)
                <div class="space-y-6">
                    @foreach($meditations as $meditation)
                        <div class="bg-white dark:bg-gray-800 rounded-[2rem] border border-slate-200 dark:border-gray-700 shadow-sm overflow-hidden flex flex-col md:flex-row">
                            
                            {{-- Side Image Section --}}
                            <div class="w-full md:w-72 shrink-0 bg-slate-100 relative">
                                @if($meditation->image)
                                    <img src="{{asset('meditation_images/'.$meditation->image)}}" class="w-full h-full object-cover"/>
                                @else
                                    <div class="w-full h-full min-h-[200px] flex items-center justify-center bg-emerald-50">
                                        <i class="bi bi-image text-4xl text-emerald-200"></i>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    {{-- FIXED: Removed uppercase and adjusted font size --}}
                                    <span class="px-3 py-1 bg-emerald-600 text-white text-xs font-black rounded-lg tracking-widest shadow-md">
                                        {{ optional($meditation->meditationType)->name }}
                                    </span>
                                </div>
                            </div>

                            {{-- Content Section --}}
                            <div class="p-8 flex-1">
                                <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-6">
                                    <div>
                                        {{-- FIXED: Removed uppercase --}}
                                        <h3 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">
                                            {{ $meditation->title }}
                                        </h3>
                                        {{-- FIXED: Removed uppercase --}}
                                        <div class="flex items-center mt-1 text-emerald-600 font-bold text-xs tracking-widest">
                                            <i class="bi bi-stopwatch-fill mr-1.5"></i> {{ $meditation->duration }} Minutes Session
                                        </div>
                                    </div>

                                    @if($meditation->video_url)
                                        {{-- FIXED: Removed uppercase --}}
                                        <a href="{{ $meditation->video_url }}" target="_blank"
                                           class="inline-flex items-center px-5 py-2.5 bg-emerald-600 text-white text-xs font-black rounded-xl hover:bg-emerald-700 transition-all tracking-widest shadow-lg">
                                            <i class="bi bi-play-circle-fill mr-2 text-base"></i> Watch Session
                                        </a>
                                    @endif
                                </div>

                                {{-- Description --}}
                                <div class="mb-6">
                                    {{-- FIXED: Removed uppercase and adjusted font size --}}
                                    <h4 class="text-xs font-black text-slate-400 tracking-[0.1em] mb-2">About this practice</h4>
                                    <p class="text-slate-600 dark:text-slate-400 text-sm font-medium leading-relaxed">
                                        {{ $meditation->description }}
                                    </p>
                                </div>

                                {{-- Steps Logic --}}
                                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-6 border border-slate-100 dark:border-gray-700">
                                    {{-- FIXED: Removed uppercase and adjusted font size --}}
                                    <h4 class="text-xs font-black text-emerald-600 tracking-[0.1em] mb-4">
                                        <i class="bi bi-list-check mr-1"></i> Meditation Journey
                                    </h4>
                                    
                                    <div class="space-y-3">
                                        <div class="flex gap-4">
                                            <div class="shrink-0 w-8 h-8 bg-white dark:bg-gray-800 rounded-lg flex items-center justify-center shadow-sm border border-slate-100 text-emerald-500 font-black text-sm">
                                                1
                                            </div>
                                            <div class="text-sm font-bold text-slate-700 dark:text-slate-300 py-1.5">
                                                {{ $meditation->steps }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-slate-200">
                    <i class="bi bi-wind text-5xl text-slate-200 mb-4 block"></i>
                    {{-- FIXED: Removed uppercase --}}
                    <h3 class="text-xl font-black text-slate-400 tracking-widest">Library is empty</h3>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
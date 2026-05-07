<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight">
                    <i class="bi bi-emoji-smile-fill text-emerald-500 mr-2"></i> {{ __('Mood History') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Reflect on your emotional journey and find your balance.</p>
            </div>

            {{-- FIXED: Back button now on the right side --}}
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex justify-end items-center">
                {{-- FIXED: Removed uppercase --}}
                <a href="{{ route('mood.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1">
                    <i class="bi bi-plus-lg mr-2"></i> Track New Mood
                </a>
            </div>

            <div class="space-y-4">
                @forelse($moods as $mood)
                    <div class="group bg-white dark:bg-gray-800 p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all hover:scale-[1.01]">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center space-x-6">
                                <div class="w-16 h-16 bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl flex items-center justify-center text-3xl shadow-inner">
                                    @switch($mood->mood)
                                        @case('happy') 🙂 @break
                                        @case('sad') 😢 @break
                                        @case('excited') 🤩 @break
                                        @case('normal') 😐 @break
                                        @case('anxious') 😟 @break
                                        @case('calm') 😌 @break
                                        @case('stressed') 😣 @break
                                        @case('angry') 😡 @break
                                        @default <i class="bi bi-flower1 text-emerald-500"></i>
                                    @endswitch
                                </div>
                                
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 dark:text-white capitalize">
                                        {{ $mood->mood }}
                                    </h3>
                                    @if($mood->note)
                                        <p class="text-slate-500 dark:text-slate-400 mt-1">"{{ $mood->note }}"</p>
                                    @endif
                                </div>
                            </div>

                            <div class="text-left md:text-right px-4">
                                {{-- FIXED: Removed uppercase --}}
                                <p class="text-xs font-black text-emerald-600 dark:text-emerald-400 tracking-widest">
                                    {{ $mood->created_at->format('M d, Y') }}
                                </p>
                                <p class="text-xs font-bold text-slate-400">
                                    at {{ $mood->created_at->format('H:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-16 text-center shadow-xl shadow-slate-200/50 border border-dashed border-slate-300">
                        <div class="w-24 h-24 bg-slate-50 dark:bg-slate-900/50 mx-auto rounded-[2rem] flex items-center justify-center text-5xl mb-6 shadow-inner text-slate-300">
                            <i class="bi bi-journal-bookmark-fill text-emerald-400"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-2">No moods recorded yet</h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-8 max-w-sm mx-auto">
                            Start tracking your mood to understand your emotional journey and build a peaceful routine.
                        </p>
                        {{-- FIXED: Removed uppercase --}}
                        <a href="{{ route('mood.create') }}"
                           class="inline-block bg-emerald-500 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition-all">
                            Track Your First Mood
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
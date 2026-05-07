<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <svg class="w-8 h-8 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    {{ __('Progress Overview') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Tracking your emotional growth and consistency.</p>
            </div>
            
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if($groupedMoods->isEmpty())
                <div class="bg-white dark:bg-gray-800 p-16 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 text-center">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 font-black tracking-widest text-lg">No mood data yet</p>
                    <p class="text-slate-400 text-base mt-2">Start tracking your mood</p>
                </div>
            @else

                {{-- Weekly Summary --}}
                @if($weeklySummaryMood)
                    <div class="mb-12 relative overflow-hidden bg-emerald-500 rounded-[2.5rem] p-10 shadow-2xl shadow-emerald-200/50">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                        <div class="relative z-10 flex flex-col md:flex-row items-center gap-6 text-center md:text-left">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-sm backdrop-blur-sm">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-white/80 text-xs font-black tracking-[0.3em] mb-1">Weekly Summary</h3>
                                {{-- Removed italic --}}
                                <p class="text-white text-2xl md:text-3xl font-bold tracking-tight">
                                    You mostly felt <span class="underline decoration-white/40 decoration-4 underline-offset-4">{{ ucfirst($weeklySummaryMood) }}</span> this week
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Date-wise Mood Groups --}}
                <div class="space-y-12">
                    @foreach($groupedMoods as $date => $moods)
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-slate-100 dark:border-gray-700 text-emerald-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                {{-- Removed italic --}}
                                <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tighter">
                                    {{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}
                                </h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($moods as $mood)
                                    <div class="bg-white dark:bg-gray-800 p-6 rounded-[2rem] border border-white dark:border-gray-700 shadow-sm transition-all hover:shadow-md">
                                        <div class="flex items-center gap-5">
                                            <div class="w-16 h-16 bg-slate-50 dark:bg-gray-900/50 rounded-2xl flex items-center justify-center text-4xl shadow-inner border border-slate-50 dark:border-gray-700">
                                                @switch($mood->mood)
                                                    @case('happy') 😊 @break @case('sad') 😔 @break
                                                    @case('angry') 😡 @break @case('stressed') 😣 @break
                                                    @case('anxious') 😟 @break @case('excited') 🤩 @break
                                                    @case('calm') 😌 @break @case('normal') 😐 @break
                                                    @default 🙂
                                                @endswitch
                                            </div>
                                            <div>
                                                {{-- Removed italic --}}
                                                <p class="text-xl font-black text-slate-900 dark:text-white tracking-tighter leading-none">
                                                    @switch($mood->mood)
                                                        @case('happy') Happy @break @case('sad') Sad @break
                                                        @case('angry') Angry @break @case('stressed') Stressed @break
                                                        @case('anxious') Anxious @break @case('excited') Excited @break
                                                        @case('calm') Calm @break @case('normal') Normal @break
                                                        @default {{ ucfirst($mood->mood) }}
                                                    @endswitch
                                                </p>
                                                <div class="flex items-center text-emerald-500 text-[11px] font-black tracking-widest mt-2">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $mood->created_at->format('h:i A') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-broadcast mr-3"></i>
                    {{ $expert->name }} Upcoming Webinars
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">
                    Live sessions and digital workshops
                </p>
            </div>
            
            <a href="{{ route('experts.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Expert List
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($expert->webinars->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 p-16 text-center">
                    <div class="w-16 h-16 bg-slate-50 dark:bg-gray-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-calendar-x text-3xl text-slate-300"></i>
                    </div>
                    <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">No upcoming webinars available.</p>
                </div>
            @else

                <div class="space-y-8">
                    @foreach($expert->webinars as $webinar)
                        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 p-8 transition-all hover:shadow-2xl">

                            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                                {{-- Added the icon before the title --}}
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500 flex-shrink-0">
                                        <i class="bi bi-camera-video-fill text-xl"></i>
                                    </div>
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter leading-tight">
                                        {{ $webinar->title }}
                                    </h3>
                                </div>
                                
                                <span class="text-xs font-black px-4 py-2 rounded-full tracking-widest {{ $webinar->can_join ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                    @if($webinar->can_join) Live Now @elseif($webinar->is_upcoming) Scheduled @else Ended @endif
                                </span>
                            </div>

                            <p class="text-sm font-black text-emerald-600 tracking-wide flex items-center mb-4">
                                <i class="bi bi-clock-fill mr-2"></i>
                                {{ \Carbon\Carbon::parse($webinar->date_time)->format('F d, Y - h:i A') }}
                            </p>

                            @if($webinar->description)
                                <div class="mb-6 p-5 bg-slate-50 dark:bg-gray-900/50 rounded-3xl border border-slate-100 dark:border-gray-700">
                                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed font-medium">
                                        {{ $webinar->description }}
                                    </p>
                                </div>
                            @endif

                            <div class="mt-6">
                                @if($webinar->can_join)
                                    <a href="{{ $webinar->meeting_link }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center bg-emerald-500 text-white px-8 py-3 rounded-2xl font-black tracking-widest text-sm hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-200">
                                        Join Webinar
                                    </a>

                                @elseif($webinar->is_upcoming)
                                    <span class="inline-flex items-center bg-amber-50 text-amber-600 border border-amber-100 px-6 py-3 rounded-2xl text-xs font-black tracking-widest">
                                        Starts At {{ $webinar->date_time->timezone(config('app.timezone'))->format('d M Y h:i A') }}
                                    </span>

                                @else
                                    <span class="inline-flex items-center bg-slate-100 text-slate-400 px-6 py-3 rounded-2xl text-xs font-black tracking-widest">
                                        Webinar Ended
                                    </span>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
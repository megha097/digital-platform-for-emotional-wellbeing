<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-play-circle-fill mr-3 text-emerald-500"></i>
                    {{ $course->title }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">
                    Course Curriculum ({{ $course->sessions_count }} Specialized Sessions )
                </p>
            </div>
            
            {{-- Standardized Back to Dashboard Link --}}
            <a href="{{ route('user.expert.courses.show',['expert' => $course->expert->id]) }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Courses
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($course->sessions->count() > 0)
                <div class="space-y-8">
                    @foreach($course->sessions as $index => $session)
                        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 overflow-hidden transition-all hover:shadow-2xl p-8">
                            
                            {{-- Session Header --}}
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                <div class="flex items-center gap-5">
                                    <div class="w-12 h-12 flex items-center justify-center bg-emerald-500 text-white font-black rounded-2xl shadow-lg shadow-emerald-200 text-lg">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter">
                                            {{ $session->title }}
                                        </h3>
                                        <div class="flex items-center mt-1">
                                            @php
                                                $isYoutube = $session->session_type === 'youtube';
                                            @endphp
                                            {{-- Session Type: text-xs, no uppercase --}}
                                            <span class="flex items-center text-xs font-black tracking-wide {{ $isYoutube ? 'text-red-500' : 'text-emerald-600' }}">
                                                <i class="bi {{ $isYoutube ? 'bi-youtube' : 'bi-mic-fill' }} mr-1.5 text-sm"></i>
                                                {{ ucfirst($session->session_type) }} Session
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Status Badge: text-xs, no uppercase --}}
                                <span class="bg-slate-100 dark:bg-gray-700 text-slate-500 text-xs font-black tracking-widest px-4 py-2 rounded-full">
                                    Module {{ $index + 1 }}
                                </span>
                            </div>

                            {{-- Description --}}
                            @if($session->description)
                                <div class="mb-8 p-5 bg-slate-50 dark:bg-gray-900/50 rounded-3xl border border-slate-100 dark:border-gray-700">
                                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed font-medium">
                                        {{ $session->description }}
                                    </p>
                                </div>
                            @endif

                            {{-- Media Content --}}
                            <div class="relative group/media">
                                {{-- YouTube Player --}}
                                @if($session->session_type === 'youtube' && $session->youtube_link)
                                    <div class="aspect-video rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white dark:border-gray-700 bg-slate-200">
                                        <iframe class="w-full h-full"
                                                src="https://www.youtube.com/embed/{{ preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $session->youtube_link, $matches) ? $matches[1] : '' }}"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen>
                                        </iframe>
                                    </div>
                                @endif

                                {{-- Improved Audio Player --}}
                                @if($session->session_type === 'audio' && $session->audio_file)
                                    <div class="bg-gradient-to-br from-emerald-600 via-emerald-700 to-emerald-900 p-10 rounded-[2.5rem] border-4 border-white dark:border-gray-700 shadow-2xl relative overflow-hidden">
                                        
                                        <div class="absolute inset-0 opacity-10 pointer-events-none flex items-center justify-center">
                                            <i class="bi bi-soundwave text-[180px] text-white"></i>
                                        </div>

                                        <div class="relative z-10 flex flex-col items-center">
                                            <div class="w-20 h-20 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center mb-6 shadow-xl">
                                                <i class="bi bi-mic-fill text-4xl text-white"></i>
                                            </div>
                                            
                                            <h4 class="text-emerald-100 font-black tracking-widest text-xs mb-6">
                                                High-Definition Audio Session
                                            </h4>

                                            <div class="w-full max-w-md bg-white/10 backdrop-blur-lg p-4 rounded-3xl border border-white/20 shadow-inner">
                                                <audio controls class="w-full">
                                                    <source src="{{ asset('uploads/sessions/audio/'.$session->audio_file) }}">
                                                    Your browser does not support audio.
                                                </audio>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white dark:bg-gray-800 rounded-[3rem] shadow-xl shadow-slate-200/40 border border-white dark:border-gray-700 p-20 text-center">
                    <div class="w-20 h-20 bg-slate-50 dark:bg-gray-700 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-camera-video-off text-4xl text-slate-300"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">
                        No Sessions Found
                    </h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-bold tracking-tight opacity-60">
                        Content for this course is coming soon
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-journal-bookmark-fill mr-3 text-emerald-500"></i>
                    {{ __('List of Courses') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">
                    Explore available learning programs ( {{ $courses->count() }} specialized courses )
                </p>
            </div>
            
            {{-- Standardized Back to Dashboard Link --}}
            <a href="{{ route('experts.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($courses as $course)
                        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 overflow-hidden transition-all hover:shadow-2xl group">
                            
                            {{-- Course Thumbnail --}}
                            <div class="relative h-52 overflow-hidden">
                                <img
                                    src="{{ $course->cover_image ? asset('uploads/courses/'.$course->cover_image) : 'https://ui-avatars.com/api/?name=' . urlencode($course->title) . '&size=400&background=10b981&color=fff' }}"
                                    alt="{{ $course->title }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                >
                                <div class="absolute top-4 left-4">
                                    {{-- Sessions Badge: No uppercase, increased to text-xs --}}
                                    <span class="bg-emerald-500 text-white text-xs font-black tracking-wide px-3 py-1.5 rounded-full shadow-lg">
                                        {{ $course->sessions_count }} Sessions
                                    </span>
                                </div>
                            </div>

                            {{-- Card Content --}}
                            <div class="p-8">
                                <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter mb-3">
                                    {{ $course->title }}
                                </h3>

                                <div x-data="{ expanded: false }" class="mb-6">
                                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed font-medium">
                                        <span x-show="!expanded">{{ Str::limit($course->description, 90) }}</span>
                                        <span x-show="expanded" x-cloak>{{ $course->description }}</span>
                                    </p>
                                    
                                    @if(strlen($course->description) > 90)
                                        <button @click="expanded = !expanded" 
                                                class="mt-2 text-emerald-600 text-xs font-black tracking-wide focus:outline-none flex items-center">
                                            <span x-show="!expanded" class="flex items-center">
                                                Read Details <i class="bi bi-plus-circle-fill ml-1.5 text-[12px]"></i>
                                            </span>
                                            <span x-show="expanded" x-cloak class="flex items-center">
                                                Show Less <i class="bi bi-dash-circle-fill ml-1.5 text-[12px]"></i>
                                            </span>
                                        </button>
                                    @endif
                                </div>

                                {{-- Footer --}}
                                <div class="flex items-center justify-between pt-6 border-t border-slate-100 dark:border-gray-700">
                                    <div>
                                        <span class="block text-xs font-black text-slate-400 tracking-widest">Price</span>
                                        <span class="text-lg font-black text-emerald-600">Free</span>
                                    </div>

                                    {{-- View Course Button: text-sm, no uppercase --}}
                                    <a href="{{ route('user.expert.courses.detail', $course->id) }}"
                                       class="inline-flex items-center justify-center bg-emerald-500 text-white px-6 py-3 rounded-xl font-black tracking-widest text-sm transition-all hover:bg-emerald-600 hover:shadow-lg shadow-md group/btn">
                                        View Course
                                        <i class="bi bi-arrow-right ml-2 transform group-hover/btn:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-[3rem] shadow-xl shadow-slate-200/40 border border-white dark:border-gray-700 p-20 text-center">
                    <div class="w-20 h-20 bg-slate-50 dark:bg-gray-700 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-journal-x text-4xl text-slate-300"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">
                        No Courses Found
                    </h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-bold tracking-tight opacity-60">
                        Check back later for new programs
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
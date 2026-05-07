<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-person-badge-fill mr-3 text-emerald-500"></i>
                    {{ __('Expert Directory') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Connect with our team of professional guides and specialists.</p>
            </div>
            
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($experts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($experts as $expert)
                        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 overflow-hidden transition-all hover:shadow-2xl">
                            
                            <div class="p-8 text-center">
                                {{-- Profile Image --}}
                                <div class="relative inline-block mb-6">
                                    <img
                                        src="{{ $expert->profile_image ? asset('expert_images/'.$expert->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode($expert->user->name) . '&size=200&background=10b981&color=fff' }}"
                                        alt="Profile Image"
                                        class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-emerald-50 shadow-sm"
                                    >
                                </div>

                                {{-- Name & Title --}}
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter mb-1">
                                    {{ $expert->user->name }}
                                </h3>
                                <p class="text-emerald-600 text-sm font-black tracking-widest mb-4">
                                    Professional Guide
                                </p>

                                {{-- Updated Bio Section with Read More Logic --}}
                                <div x-data="{ expanded: false }" class="mb-6 px-2 text-center">
                                    <p class="text-slate-600 dark:text-slate-400 text-base leading-relaxed font-medium transition-all duration-300">
                                        <span x-show="!expanded">{{ Str::limit($expert->bio, 100) }}</span>
                                        <span x-show="expanded" x-cloak>{{ $expert->bio }}</span>
                                    </p>
                                    
                                    @if(strlen($expert->bio) > 100)
                                        <button @click="expanded = !expanded" 
                                                class="mt-2 text-emerald-600 text-xs font-black tracking-widest hover:text-emerald-700 focus:outline-none">
                                            <span x-show="!expanded">Read Full Bio <i class="bi bi-chevron-down ml-1"></i></span>
                                            <span x-show="expanded" x-cloak>Show Less <i class="bi bi-chevron-up ml-1"></i></span>
                                        </button>
                                    @endif
                                </div>

                                {{-- Contact Info --}}
                                <div class="space-y-2 mb-8">
                                    <div class="flex items-center justify-center text-slate-500 font-bold text-sm tracking-tight">
                                        <i class="bi bi-envelope-at-fill mr-2 text-emerald-500 text-base"></i>
                                        {{ $expert->user->email }}
                                    </div>
                                    <div class="flex items-center justify-center text-slate-500 font-bold text-sm tracking-tight">
                                        <i class="bi bi-telephone-fill mr-2 text-emerald-500 text-base"></i>
                                        {{ $expert->phone }}
                                    </div>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="space-y-3">
                                    {{-- Send Message: Updated to text-sm --}}
                                    <a href="{{ route('message.show', $expert->user->id) }}"
                                       class="relative flex items-center justify-center bg-emerald-500 text-white w-full py-4 rounded-2xl font-black tracking-widest text-sm transition-all hover:bg-emerald-600 shadow-lg shadow-emerald-200/50">
                                        
                                        @if(isset($expert->unread_count) && $expert->unread_count > 0)
                                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-black px-2.5 py-1 rounded-full border-2 border-white">
                                                {{ $expert->unread_count }}
                                            </span>
                                        @endif

                                        <i class="bi bi-chat-left-text-fill mr-2 text-base"></i>
                                        Send Message
                                    </a>

                                    <div class="grid grid-cols-2 gap-3">
                                        {{-- Courses: Updated to text-sm --}}
                                        <a href="{{ route('user.expert.courses.show', $expert->id) }}"
                                           class="flex items-center justify-center bg-emerald-50 text-emerald-700 py-3.5 rounded-xl font-black tracking-widest text-sm border border-emerald-100 transition-all hover:bg-emerald-100">
                                            <i class="bi bi-mortarboard-fill mr-2 text-base"></i>
                                            Courses
                                        </a>

                                        {{-- Webinars: Updated to text-sm --}}
                                        <a href="{{ route('user.expert.webinars', $expert->id) }}"
                                           class="flex items-center justify-center bg-emerald-50 text-emerald-700 py-3.5 rounded-xl font-black tracking-widest text-sm border border-emerald-100 transition-all hover:bg-emerald-100">
                                            <i class="bi bi-broadcast mr-2 text-base"></i>
                                            Webinars
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-slate-200">
                    <i class="bi bi-person-x text-5xl text-slate-300 mb-4"></i>
                    <p class="text-xl font-black text-slate-400 tracking-widest">No Experts Available.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
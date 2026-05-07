<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-journal-text mr-3"></i>
                    Reading Blog
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">
                    Explore deep insights into wellness and mental health
                </p>
            </div>
            
            <a href="{{ route('blogs.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Blogs
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Main Article Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-[3rem] shadow-xl shadow-slate-200/40 border border-white dark:border-gray-700 overflow-hidden">
                
                {{-- Featured Image --}}
                <div class="relative h-[400px] overflow-hidden">
                    @if($blog->image)
                        <img src="{{ asset('uploads/blogs/'.$blog->image) }}"
                            class="w-full h-full object-cover rounded-lg"
                            alt="{{ $blog->title }}">
                    @else
                        <div class="w-full h-64 bg-slate-200 flex items-center justify-center rounded-lg">
                            <span class="text-slate-500 text-sm">No Image Available</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-8 left-8 right-8">
                        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tighter leading-tight">
                            {{ $blog->title }}
                        </h1>
                    </div>
                </div>

                <div class="p-8 md:p-12">
                    {{-- Author Meta Header --}}
                    <div class="flex flex-wrap items-center justify-between gap-6 mb-10 pb-8 border-b border-slate-100 dark:border-gray-700">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-emerald-500 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-md border-2 border-emerald-100">
                                {{ substr($blog->expert->user->name ?? 'A', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-black text-emerald-600 uppercase tracking-[0.2em] mb-1">Written By</p>
                                <p class="text-lg font-black text-slate-900 dark:text-white leading-none">
                                    {{ $blog->expert->user->name ?? 'Unknown Author' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-8">
                            <div class="text-right">
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Published</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
                                    {{ $blog->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Views</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
                                    {{ number_format($blog->views_count) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Article Content --}}
                    <div class="prose prose-emerald prose-lg max-w-none text-slate-700 dark:text-slate-300 font-medium leading-relaxed mb-12">
                        {!! nl2br(e($blog->description)) !!}
                    </div>

                    {{-- Muted/Dull Contrast Engagement Bar --}}
                    <div class="bg-slate-200 dark:bg-slate-700 rounded-[2.5rem] p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                        
                        {{-- Like Button --}}
                        <div class="flex items-center gap-4">
                            @auth
                            <button onclick="toggleLike({{ $blog->id }})" 
                                    class="flex items-center gap-4 bg-white dark:bg-slate-800 px-8 py-4 rounded-2xl border border-slate-300 dark:border-slate-600 group transition-all active:scale-95 shadow-sm">
                                <svg id="heart-icon"
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="w-7 h-7 transition duration-300 
                                     {{ $isLiked ? 'text-rose-500 fill-rose-500' : 'text-slate-400 fill-none' }}"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 016.364 6.364L12 21.364 4.318 12.682a4.5 4.5 0 010-6.364z" />
                                </svg>
                                <span id="likes-count" class="text-lg font-black text-slate-700 dark:text-white">
                                    {{ $blog->likes_count }}
                                </span>
                            </button>
                            @endauth
                        </div>

                        {{-- Share Links --}}
                        <div class="flex items-center gap-4">
                            <span class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mr-2">Share Story:</span>
                            
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank"
                               class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white dark:bg-slate-800 text-blue-600 border border-slate-300 dark:border-slate-600 shadow-sm transition-all hover:-translate-y-1">
                                <i class="bi bi-facebook text-xl"></i>
                            </a>

                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}" target="_blank"
                               class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white dark:bg-slate-800 text-sky-500 border border-slate-300 dark:border-slate-600 shadow-sm transition-all hover:-translate-y-1">
                                <i class="bi bi-twitter-x text-xl"></i>
                            </a>

                            <a href="https://api.whatsapp.com/send?text={{ url()->current() }}" target="_blank"
                               class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white dark:bg-slate-800 text-green-600 border border-slate-300 dark:border-slate-600 shadow-sm transition-all hover:-translate-y-1">
                                <i class="bi bi-whatsapp text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @auth
    <script>
    function toggleLike(blogId) {
        fetch(`/blogs/${blogId}/like`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            let heart = document.getElementById('heart-icon');
            let count = document.getElementById('likes-count');
            count.innerText = data.likes_count;

            if (data.liked) {
                heart.classList.remove('text-slate-400', 'fill-none');
                heart.classList.add('text-rose-500', 'fill-rose-500');
            } else {
                heart.classList.remove('text-rose-500', 'fill-rose-500');
                heart.classList.add('text-slate-400', 'fill-none');
            }
        });
    }
    </script>
    @endauth
</x-app-layout>
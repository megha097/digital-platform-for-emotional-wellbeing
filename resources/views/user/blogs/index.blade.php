<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-journal-richtext mr-3"></i>
                    Wellness Insights
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">
                    Latest stories and expert advice for your mental well-being
                </p>
            </div>
            
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($blogs as $blog)
                <div class="group bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/40 border border-white dark:border-gray-700 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:scale-[1.02]">
                    
                    {{-- Blog Image --}}
                    <div class="relative h-56 overflow-hidden">
                        @if($blog->image)
                            <img src="{{ asset('uploads/blogs/'.$blog->image) }}"
                                class="w-full h-full object-cover"
                                alt="{{ $blog->title }}">
                        @else
                            <div class="w-full h-full bg-slate-200 flex items-center justify-center">
                                <span class="text-slate-500 text-sm">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-8">
                        {{-- Author & Date - Now Darker for better visibility --}}
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 font-bold text-xs">
                                {{ substr($blog->expert->user->name ?? 'U', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-700 dark:text-slate-200 uppercase tracking-widest leading-none">
                                    {{ $blog->expert->user->name ?? 'Unknown Author' }}
                                </p>
                                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-1">
                                    {{ $blog->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>

                        {{-- Full Title --}}
                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter mb-3 leading-tight">
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="hover:text-slate-900 dark:hover:text-white transition-none">
                                {{ $blog->title }}
                            </a>
                        </h3>

                        {{-- Content Preview --}}
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed font-medium mb-6">
                            {{ \Illuminate\Support\Str::limit($blog->description, 100) }}
                        </p>

                        {{-- Footer Stats --}}
                        <div class="flex items-center justify-between pt-6 border-t border-slate-100 dark:border-gray-700">
                            <div class="flex items-center gap-4">
                                @auth
                                <button onclick="toggleLike({{ $blog->id }})" class="flex items-center gap-1.5 group/like">
                                    <svg id="heart-icon-{{$blog->id}}"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 transition duration-300 transform group-active/like:scale-125
                                        {{ $blog->has_like ? 'text-rose-500 fill-rose-500' : 'text-slate-600 fill-none' }}"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 016.364 6.364L12 21.364 4.318 12.682a4.5 4.5 0 010-6.364z" />
                                    </svg>
                                    <span id="likes-count-{{$blog->id}}" class="text-xs font-black text-slate-700 dark:text-slate-200 tracking-tighter">
                                        {{ $blog->likes_count }}
                                    </span>
                                </button>
                                @endauth

                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-eye text-slate-600 dark:text-slate-400 text-lg"></i>
                                    <span class="text-xs font-black text-slate-700 dark:text-slate-200 tracking-tighter">{{ $blog->views_count }}</span>
                                </div>
                            </div>

                            <a href="{{ route('blogs.show', $blog->slug) }}" class="text-xs font-black text-emerald-600 uppercase tracking-widest hover:translate-x-1 transition-transform">
                                READ BLOG →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $blogs->links() }}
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
                let heart = document.getElementById('heart-icon-'+blogId);
                let count = document.getElementById('likes-count-'+blogId);
                count.innerText = data.likes_count;

                if (data.liked) {
                    heart.classList.remove('text-slate-600', 'fill-none');
                    heart.classList.add('text-rose-500', 'fill-rose-500');
                } else {
                    heart.classList.remove('text-rose-500', 'fill-rose-500');
                    heart.classList.add('text-slate-600', 'fill-none');
                }
            });
        }
    </script>
    @endauth
</x-app-layout>
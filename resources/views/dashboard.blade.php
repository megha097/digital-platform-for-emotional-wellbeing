<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight">
                    <i class="bi bi-house-heart text-emerald-500 mr-2"></i> {{ __('Emotional Well-Being Center') }}
                </h2>
                <p class="text-slate-500 text-sm mt-1">Welcome back, {{ Auth::user()->name }}. Your journey to peace continues here.</p>
            </div>
            <div class="px-4 py-2 bg-white/50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-600 shadow-sm">
                <i class="bi bi-calendar3 mr-2 text-emerald-500"></i> {{ now()->format('l, F jS') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-gradient-to-r from-emerald-600 to-teal-500 rounded-[2.5rem] p-8 text-white shadow-xl shadow-emerald-100 mb-10 flex justify-between items-center overflow-hidden relative">
                <div class="relative z-10">
                    {{-- REMOVED: italic --}}
                    <h1 class="text-4xl font-black mb-2 uppercase tracking-tighter">Hello, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                    <p class="opacity-90 text-lg font-medium">Ready to nourish your mind today?</p>
                </div>
                <i class="bi bi-brightness-high text-8xl opacity-20 absolute -right-4 -bottom-4 rotate-12"></i>
                <i class="bi bi-sun text-6xl opacity-30 relative z-10 hidden md:block animate-pulse"></i>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <a href="{{ route('mood.index') }}" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-emerald-100 dark:bg-emerald-900/30 rounded-[1.5rem] flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-4xl group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="bi bi-emoji-smile-fill"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Daily Mood Check</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Track your daily mood and emotional state to discover patterns over time.</p>
                            <span class="inline-block mt-3 text-sm font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">Check-in Now →</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('meditation.index') }}" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-indigo-100 dark:bg-indigo-900/30 rounded-[1.5rem] flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-4xl group-hover:bg-indigo-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Meditation Practice</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Access guided techniques to help you stay grounded and maintain focus.</p>
                            <span class="inline-block mt-3 text-sm font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">Start Practice →</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('guided.meditations.index') }}" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-purple-100 dark:bg-purple-900/30 rounded-[1.5rem] flex items-center justify-center text-purple-600 dark:text-purple-400 text-4xl group-hover:bg-purple-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="bi bi-headphones"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Guided Meditation</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Follow professionally narrated meditation sessions.</p>
                            <span class="inline-block mt-3 text-sm font-black text-purple-600 dark:text-purple-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">Start Listening →</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('progress.index') }}" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-blue-100 dark:bg-blue-900/30 rounded-[1.5rem] flex items-center justify-center text-blue-600 dark:text-blue-400 text-4xl group-hover:bg-blue-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Your Progress</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Visualize your growth and see your emotional progress over the month.</p>
                            <span class="inline-block mt-3 text-sm font-black text-blue-600 dark:text-blue-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">View Stats →</span>
                        </div>
                    </div>
                </a>

                <a href="/experts" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-rose-100 dark:bg-rose-900/30 rounded-[1.5rem] flex items-center justify-center text-rose-600 dark:text-rose-400 text-4xl group-hover:bg-rose-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Wellness Experts</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Meet our experts and connect for personalized wellness guidance.</p>
                            <span class="inline-block mt-3 text-sm font-black text-rose-600 dark:text-rose-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">Find Expert →</span>
                        </div>
                    </div>
                </a>

                <a href="/blogs" class="group bg-white dark:bg-gray-800 p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 transition-all duration-500 hover:scale-[1.02]">
                    <div class="flex items-center p-6 space-x-6">
                        <div class="w-20 h-20 bg-orange-100 dark:bg-orange-900/30 rounded-[1.5rem] flex items-center justify-center text-orange-600 dark:text-orange-400 text-4xl group-hover:bg-orange-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="bi bi-journal-richtext"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">Wellness Blogs</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Stay informed with expert blogs and emotional wellness resources.</p>
                            <span class="inline-block mt-3 text-sm font-black text-orange-600 dark:text-orange-400 uppercase tracking-wider group-hover:translate-x-2 transition-transform">Read Blogs →</span>
                        </div>
                    </div>
                </a>

            </div>

           {{-- Feedback Card: Now fully clickable --}}
            <a href="/contact" class="group mt-12 block bg-slate-800 dark:bg-gray-900 rounded-[2.5rem] p-10 shadow-2xl transition-all duration-500 hover:scale-[1.01] hover:bg-slate-700 text-white border border-slate-700">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center space-x-6 mb-6 md:mb-0 text-center md:text-left">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl border border-white/20 group-hover:bg-emerald-500 group-hover:border-emerald-400 transition-all duration-500">
                            <i class="bi bi-chat-heart text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black">Share Feedback</h3>
                            <p class="text-slate-400 max-w-sm">Your experience matters. Tell us how we can improve your wellness journey.</p>
                        </div>
                    </div>
                    {{-- The button now acts as a visual guide since the whole card is a link --}}
                    <div class="px-10 py-4 bg-white text-slate-800 font-black rounded-2xl group-hover:bg-emerald-500 group-hover:text-white transition-all transform shadow-xl">
                        GIVE FEEDBACK →
                    </div>
                </div>
            </a>

        </div>
    </div>
</x-app-layout>
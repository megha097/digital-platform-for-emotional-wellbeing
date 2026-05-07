<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter">
                    <i class="fa-solid fa-bell text-emerald-500 mr-2"></i> {{ __('Meditation Practice') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Find your inner peace and clarity through guided practice.</p>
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
                <a href="{{ route('meditation.create') }}"
                    class="inline-flex items-center px-6 py-3 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1">
                    <i class="bi bi-plus-lg mr-2"></i> Add New Meditation
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($meditations as $meditation)
                <div class="group bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 overflow-hidden transition-all hover:scale-[1.01]">
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                {{-- FIXED: Removed uppercase --}}
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-black rounded-full tracking-widest">
                                    {{ $meditation->type }}
                                </span>
                                <h3 class="text-2xl font-black text-slate-800 dark:text-white mt-2">{{ $meditation->title }}</h3>
                            </div>
                            <div class="text-right">
                                <span class="text-emerald-500 font-black text-xl">{{ $meditation->duration }}</span>
                                {{-- FIXED: Removed uppercase --}}
                                <span class="text-slate-400 text-xs font-bold block">Minutes</span>
                            </div>
                        </div>

                        <p class="text-slate-600 dark:text-slate-400 mb-6 line-clamp-2 font-medium">
                            {{ $meditation->description }}
                        </p>

                        @if($meditation->image)
                        <div class="mb-6 rounded-2xl overflow-hidden shadow-inner bg-slate-100">
                            <img src="{{ asset('meditations/'.$meditation->image) }}" alt="{{ $meditation->title }}" class="w-full h-48 object-cover">
                        </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-100 dark:border-gray-700">
                            <div class="flex space-x-2">
                                {{-- FIXED: Removed uppercase --}}
                                <a href="{{ route('meditation.show', $meditation->id) }}"
                                    class="px-6 py-3 bg-emerald-500 text-white text-xs font-black rounded-xl hover:bg-emerald-600 transition-all tracking-widest shadow-md shadow-emerald-100">
                                    Start Meditation
                                </a>
                                @if($meditation->video_url)
                                <a href="{{ $meditation->video_url }}" target="_blank"
                                    class="px-4 py-3 bg-slate-100 dark:bg-gray-700 text-slate-600 dark:text-slate-300 text-xs font-black rounded-xl hover:bg-slate-200 transition-all">
                                    <i class="bi bi-play-fill mr-1"></i> Video
                                </a>
                                @endif
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('meditation.edit', $meditation->id) }}"
                                    class="p-2 text-slate-400 hover:text-blue-500 transition-colors">
                                    <i class="bi bi-pencil-square text-lg"></i>
                                </a>
                                <form action="{{ route('meditation.destroy', $meditation->id) }}" method="POST" onsubmit="return confirm('Delete this meditation?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                                        <i class="bi bi-trash3 text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full bg-white dark:bg-gray-800 rounded-[2.5rem] p-16 text-center shadow-xl shadow-slate-200/50 border border-dashed border-slate-300">
                    <div class="w-24 h-24 bg-slate-50 dark:bg-slate-900/50 mx-auto rounded-[2rem] flex items-center justify-center text-5xl mb-6 shadow-inner text-slate-300">
                        <i class="bi bi-journal-bookmark-fill text-emerald-400"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-2">Your library is empty</h3>
                    <p class="text-slate-500 dark:text-slate-400 mb-8 max-w-sm mx-auto">
                        Start your journey by adding your first meditation practice.
                    </p>
                    {{-- FIXED: Removed uppercase --}}
                    <a href="{{ route('meditation.create') }}"
                        class="inline-block bg-emerald-500 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition-all">
                        Create Your First Session
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
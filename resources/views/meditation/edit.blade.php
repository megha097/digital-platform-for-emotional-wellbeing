<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter flex items-center">
                    <svg class="w-8 h-8 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    {{ __('Edit Meditation') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Refine and update your meditation session details.</p>
            </div>

            {{-- Moved Back button to far right of header --}}
            <a href="{{ route('meditation.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Meditation Practice
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700">

                @if ($errors->any())
                    <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <ul class="list-disc pl-2 font-bold text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('meditation.update', $meditation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            {{-- Removed uppercase --}}
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Title
                            </label>
                            <input type="text" name="title" 
                                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                                value="{{ old('title', $meditation->title) }}" required>
                        </div>

                        <div>
                            {{-- Removed uppercase --}}
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                Type
                            </label>
                            <input type="text" name="type" 
                                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                                value="{{ old('type', $meditation->type) }}" required>
                        </div>

                        <div>
                            {{-- Removed uppercase --}}
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Duration (Mins)
                            </label>
                            <input type="number" name="duration" min="5" max="60" 
                                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                                value="{{ old('duration', $meditation->duration) }}" required>
                        </div>
                    </div>

                    <div>
                        {{-- Removed uppercase --}}
                        <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                            <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                            Description
                        </label>
                        <textarea name="description" rows="3" 
                            class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                            required>{{ old('description', $meditation->description) }}</textarea>
                    </div>

                    <div>
                        {{-- Removed uppercase --}}
                        <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                            <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            Steps / Instructions
                        </label>
                        <textarea name="steps" rows="5" 
                            class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                            required>{{ old('steps', $meditation->steps) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                        <div>
                            {{-- Removed uppercase --}}
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                Video URL
                            </label>
                            <input type="url" name="video_url" 
                                class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold text-sm" 
                                value="{{ old('video_url', $meditation->video_url) }}">
                        </div>

                        <div>
                            {{-- Removed uppercase --}}
                            <label class="flex items-center text-sm font-black text-slate-900 dark:text-slate-300 mb-2 tracking-widest">
                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Update Image
                            </label>
                            
                            @if($meditation->image)
                                <div class="mb-3 px-2">
                                    {{-- Removed uppercase --}}
                                    <p class="text-[10px] font-black text-slate-400 mb-1">Current Image:</p>
                                    <img src="{{ asset('meditations/'.$meditation->image) }}" class="w-20 h-20 object-cover rounded-xl border-2 border-slate-100">
                                </div>
                            @endif

                            <input type="file" name="image" 
                                class="w-full p-3 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-2xl file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                        </div>
                    </div>

                    <div class="pt-8 flex flex-col md:flex-row items-center justify-center gap-4">
                        {{-- Removed uppercase --}}
                        <button type="submit" 
                            class="w-full md:w-auto px-12 py-4 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1 tracking-widest text-sm">
                            Update Meditation
                        </button>

                        <a href="{{ route('meditation.index') }}" 
                           class="w-full md:w-auto px-12 py-4 bg-slate-200 text-slate-700 font-black rounded-2xl hover:bg-slate-300 transition-all tracking-widest text-sm text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
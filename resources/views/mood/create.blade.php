<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            {{-- Title and Subtitle stay together on the left --}}
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 dark:text-white leading-tight tracking-tighter flex items-center">
                    <i class="fas fa-smile-beam text-emerald-500 mr-2"></i> {{ __('Mood Tracking') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">How are you feeling in this moment?</p>
            </div>
            
            {{-- Back button is now outside the text div, so it sits on the right --}}
            <a href="{{ route('mood.index') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-xl"></i>
                Back to Mood History
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700">

                <form method="POST" action="{{ route('mood.store') }}" class="space-y-8">
                    @csrf

                    <div>
                        <label class="block text-lg font-black text-slate-700 dark:text-slate-300 mb-6 tracking-tighter">
                            Select Your Mood :
                        </label>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach([
                                'happy' => '🙂 Happy',
                                'sad' => '😢 Sad',
                                'excited' => '🤩 Excited',
                                'normal' => '😐 Normal',
                                'anxious' => '😟 Anxious',
                                'calm' => '😌 Calm',
                                'stressed' => '😣 Stressed',
                                'angry' => '😡 Angry'
                            ] as $value => $label)
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="mood" value="{{ $value }}" required class="peer sr-only">
                                    <div class="p-4 text-center rounded-2xl border-2 border-slate-100 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 peer-checked:shadow-lg peer-checked:shadow-emerald-100 group-hover:scale-105">
                                        <span class="text-2xl block mb-1">{{ explode(' ', $label)[0] }}</span>
                                        <span class="text-sm font-black text-slate-600 dark:text-slate-400 peer-checked:text-emerald-600 tracking-widest">{{ explode(' ', $label)[1] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-lg font-black text-slate-700 dark:text-slate-300 mb-2 tracking-tighter">
                            Add Notes ( Optional ) :
                        </label>
                        <textarea name="note" rows="5" 
                            class="w-full p-4 bg-slate-50 dark:bg-gray-900 border-2 border-slate-100 dark:border-gray-700 rounded-[1.5rem] focus:ring-emerald-500 focus:border-emerald-500 transition-all font-bold" 
                            placeholder="Write your thoughts...">{{ old('note') }}</textarea>
                    </div>

                    <div class="pt-4 flex flex-col items-center gap-6">
                        <button type="submit" class="w-full md:w-auto px-12 py-4 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 transform hover:-translate-y-1 tracking-widest text-sm">
                            Save Mood
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
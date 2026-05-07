<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-600 leading-tight tracking-tighter flex items-center">
                    <svg class="w-8 h-8 mr-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Chat with {{ $user->name }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">Safe & Secure Conversation</p>
            </div>

            {{-- Back to Dashboard: text-sm font-black --}}
            <a href="{{ route('experts.index') }}" class="text-sm font-black text-slate-500 hover:text-emerald-600 transition-all tracking-widest no-underline flex items-center group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] shadow-2xl shadow-slate-300/50 border border-slate-200 dark:border-gray-800 overflow-hidden flex flex-col h-[750px]">

                {{-- Chat Header --}}
                <div class="px-8 py-5 border-b border-slate-100 dark:border-gray-800 bg-slate-50/50 flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-600 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-md">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 dark:text-white tracking-tight text-lg">{{ $user->name }}</h4>
                        {{-- Online Support: Increased to text-sm --}}
                        <span class="text-sm font-black text-emerald-600 tracking-wide">Online Support</span>
                    </div>
                </div>

                {{-- Chat Messages Area --}}
                <div class="flex-1 overflow-y-auto p-8 space-y-8 bg-white dark:bg-gray-900">
                    @foreach($messages as $message)
                        <div class="flex {{ $message->sender_type == 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%] flex flex-col {{ $message->sender_type == 'user' ? 'items-end' : 'items-start' }}">
                                <div class="px-6 py-4 rounded-[1.8rem] text-[15px] font-bold shadow-sm break-words leading-relaxed
                                    {{ $message->sender_type == 'user'
                                        ? 'bg-slate-100 text-slate-900 rounded-bl-none border border-slate-200'
                                        : 'bg-emerald-600 text-white rounded-br-none shadow-emerald-200/50' }}">
                                    {{ trim($message->messages) }}
                                </div>
                                <span class="text-[10px] font-black text-slate-500 mt-2 px-2 tracking-widest">
                                    {{ $message->created_at->format('h:i A') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Perfected Input Area --}}
                <div class="p-6 bg-slate-50 dark:bg-gray-800 border-t border-slate-100 dark:border-gray-700">
                    <form action="{{ route('message.store') }}" method="POST" class="flex items-center gap-3">
                        @csrf
                        <input type="hidden" name="expert_id" value="{{$user->id}}" />

                        <div class="flex-1">
                            <textarea
                                name="message"
                                placeholder="Type your message here..."
                                class="w-full h-14 px-6 py-3.5 bg-white dark:bg-gray-900 border-2 border-slate-200 focus:border-emerald-500 focus:ring-0 rounded-2xl text-slate-900 dark:text-white font-medium transition-all text-base resize-none overflow-hidden"
                                required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-14 h-14 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl transition-all shadow-lg hover:shadow-emerald-200 active:scale-95 flex items-center justify-center shrink-0 group">
                            <svg class="w-6 h-6 transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
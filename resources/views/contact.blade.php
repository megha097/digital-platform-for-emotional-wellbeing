<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-emerald-500 leading-tight tracking-tighter flex items-center">
                    <i class="bi bi-envelope-heart-fill mr-3 text-emerald-500"></i>
                    {{ __('Contact & Feedback') }}
                </h2>
                <p class="text-slate-500 text-base mt-1 font-bold tracking-tight">We're here to support your mindfulness journey.</p>
            </div>
            
            {{-- Updated font size to text-sm for consistency --}}
            <a href="{{ route('dashboard') }}" class="text-sm font-black text-slate-400 hover:text-emerald-500 transition-all tracking-widest no-underline flex items-center group">
                <i class="bi bi-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform text-lg"></i>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white dark:bg-gray-800 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-white dark:border-gray-700 overflow-hidden">
                
                <div class="p-8 md:p-12">
                    {{-- Contact Information Section --}}
                    <div class="mb-12">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-100">
                                <i class="bi bi-telephone-fill text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter">
                                Contact Information
                            </h3>
                        </div>

                        <div class="space-y-6 text-slate-600 dark:text-slate-400">
                            <p class="text-lg leading-relaxed font-bold text-slate-500 tracking-tight">
                                We would love to hear from you. If you have any questions,
                                suggestions, or need support related to meditation or mental wellness,
                                feel free to reach out to us.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                                <div class="bg-slate-50 dark:bg-gray-900/50 p-8 rounded-[2rem] border border-slate-100 dark:border-gray-700 transition-all hover:border-emerald-200 group">
                                    <p class="text-[10px] font-black text-emerald-500 tracking-widest mb-2">Email Address</p>
                                    <p class="text-lg font-black text-slate-800 dark:text-white group-hover:text-emerald-600 transition-colors">support@mindfulspace.com</p>
                                </div>
                                <div class="bg-slate-50 dark:bg-gray-900/50 p-8 rounded-[2rem] border border-slate-100 dark:border-gray-700 transition-all hover:border-emerald-200 group">
                                    <p class="text-[10px] font-black text-emerald-500 tracking-widest mb-2">Response Time</p>
                                    <p class="text-lg font-black text-slate-800 dark:text-white group-hover:text-emerald-600 transition-colors">Within 24–48 Hours</p>
                                </div>
                            </div>

                            <div class="mt-8 flex items-center p-6 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                                <i class="bi bi-chat-left-dots-fill text-emerald-500 text-xl mr-4"></i>
                                <p class="text-sm font-bold text-emerald-800 tracking-tight">
                                    You can also use the feedback form below to share your thoughts with us.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="relative py-4 mb-12">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-100"></div></div>
                        <div class="relative flex justify-center text-xs font-black tracking-[0.3em] text-slate-300 bg-white px-4">Direct Feedback</div>
                    </div>

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="mb-8 p-6 bg-emerald-600 text-white rounded-2xl flex items-center gap-4 shadow-lg shadow-emerald-100 animate-bounce-short">
                            <i class="bi bi-check-circle-fill text-2xl"></i>
                            <span class="font-black tracking-widest text-xs">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Feedback Form --}}
                    <form method="POST" action="{{ route('feedback.store') }}" class="space-y-8">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="flex items-center text-sm font-black text-slate-800 tracking-[0.2em] mb-3 ml-1">
                                    <i class="bi bi-person-fill mr-2 text-emerald-500"></i>
                                    Your Name
                                </label>
                                <input type="text" name="name" required
                                       class="w-full px-6 py-5 bg-slate-50 dark:bg-gray-900 border-2 border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl dark:text-white transition-all shadow-inner text-base font-bold placeholder:text-slate-400"
                                       placeholder="Enter your name">
                            </div>

                            <div>
                                <label class="flex items-center text-sm font-black text-slate-800 tracking-[0.2em] mb-3 ml-1">
                                    <i class="bi bi-envelope-fill mr-2 text-emerald-500"></i>
                                    Your Email
                                </label>
                                <input type="email" name="email" required
                                       class="w-full px-6 py-5 bg-slate-50 dark:bg-gray-900 border-2 border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl dark:text-white transition-all shadow-inner text-base font-bold placeholder:text-slate-400"
                                       placeholder="email@example.com">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center text-sm font-black text-slate-800 tracking-[0.2em] mb-3 ml-1">
                                <i class="bi bi-chat-square-text-fill mr-2 text-emerald-500"></i>
                                Your Feedback
                            </label>
                            <textarea name="message" rows="5" required
                                      class="w-full px-6 py-5 bg-slate-50 dark:bg-gray-900 border-2 border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl dark:text-white transition-all shadow-inner text-base font-bold placeholder:text-slate-400"
                                      placeholder="How can we help you?"></textarea>
                        </div>

                        <div class="pt-4 text-center md:text-left">
                            <button type="submit"
                                    class="group inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-black tracking-[0.2em] text-xs px-12 py-6 rounded-2xl transition-all shadow-xl shadow-emerald-100 active:scale-95">
                                Send Message
                                <i class="bi bi-send-fill ml-3 transition-transform group-hover:translate-x-1"></i>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
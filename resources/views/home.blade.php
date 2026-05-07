@extends('layouts.public')

@section('title', 'Home')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Breathing Aura Background Animation */
    @keyframes pulse-slow {
        0%, 100% { transform: translate(-50%, -5%) scale(1); opacity: 0.4; }
        50% { transform: translate(-50%, 8%) scale(1.2); opacity: 0.6; }
    }
    .aura-bg {
        animation: pulse-slow 10s ease-in-out infinite;
    }
    /* Colorful Gradient for Bottom Section */
    .bottom-gradient {
        background: linear-gradient(180deg, rgba(240,249,244,0) 0%, rgba(16,185,129,0.1) 100%);
    }
</style>

<div class="relative py-24 md:py-32 px-6 overflow-hidden">
    
    <div class="aura-bg absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[700px] bg-emerald-300/30 blur-[140px] rounded-full -z-10"></div>
    <div class="absolute -top-24 -right-24 w-[500px] h-[500px] bg-teal-100/60 blur-[120px] rounded-full -z-10"></div>

    <div class="max-w-7xl mx-auto text-center relative z-10">
        <span class="inline-block px-6 py-2 rounded-full bg-white border border-emerald-200 text-emerald-600 text-[11px] font-bold tracking-[0.3em] mb-8 shadow-sm uppercase">
            Your Sanctuary Awaits
        </span>
        
        <h1 class="text-5xl md:text-7xl font-extrabold mb-8 tracking-tight text-emerald-950 leading-[1.1]">
            Breathe in, <br class="md:hidden"> <span class="text-emerald-500 font-black">let go.</span>
        </h1>

        <p class="max-w-2xl mx-auto text-slate-600 text-lg md:text-xl leading-relaxed font-medium">
            Life can feel overwhelming. This is your <strong>safe digital space</strong> to slow down,
            understand your <strong>emotions</strong>, and gently reconnect with <strong>yourself</strong>.
        </p>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('register') }}" class="w-full sm:w-auto bg-emerald-600 text-white px-10 py-4 rounded-2xl font-bold text-base shadow-xl shadow-emerald-200 hover:bg-emerald-700 hover:scale-105 transition-all">
                Begin your journey
            </a>
            <a href="/about" class="w-full sm:w-auto bg-white text-emerald-700 px-10 py-4 rounded-2xl font-bold text-base border border-emerald-100 hover:bg-emerald-50 transition-all">
                Learn more
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 mb-20 mt-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="group p-10 bg-white/80 backdrop-blur-md border border-emerald-100 rounded-[40px] shadow-sm hover:shadow-2xl hover:shadow-emerald-900/20 hover:-translate-y-2 transition-all duration-500">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-500 transition-all duration-500">
                <i class="bi bi-emoji-smile text-emerald-600 text-2xl group-hover:text-white transition-colors"></i>
            </div>
            <h2 class="font-extrabold text-2xl mb-4 text-emerald-950 tracking-tight">Mood Tracking</h2>
            <p class="text-slate-500 leading-relaxed font-medium">
                By recording your daily moods, You begin to notice emotional patterns and triggers (which is an important first step toward emotional awareness).
            </p>
        </div>

        <div class="group p-10 bg-white/80 backdrop-blur-md border border-emerald-100 rounded-[40px] shadow-sm hover:shadow-2xl hover:shadow-emerald-900/20 hover:-translate-y-2 transition-all duration-500">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-500 transition-all duration-500">
                <i class="bi bi-bell text-emerald-600 text-2xl group-hover:text-white transition-colors"></i>
            </div>
            <h2 class="font-extrabold text-2xl mb-4 text-emerald-950 tracking-tight">Meditation Practice</h2>
            <p class="text-slate-500 leading-relaxed font-medium">
                Use our guided bell intervals to focus your breath. Regular meditation lowers stress levels and trains your mind to find stillness in a busy world.
            </p>
        </div>

        <div class="group p-10 bg-white/80 backdrop-blur-md border border-emerald-100 rounded-[40px] shadow-sm hover:shadow-2xl hover:shadow-emerald-900/20 hover:-translate-y-2 transition-all duration-500">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-500 transition-all duration-500">
                <i class="bi bi-graph-up-arrow text-emerald-600 text-2xl group-hover:text-white transition-colors"></i>
            </div>
            <h2 class="font-extrabold text-2xl mb-4 text-emerald-950 tracking-tight">Progress Overview</h2>
            <p class="text-slate-500 leading-relaxed font-medium">
                Track your emotional journey over time and gently observe your personal growth without pressure or judgment.
            </p>
        </div>

        <div class="group p-10 bg-white/80 backdrop-blur-md border border-emerald-100 rounded-[40px] shadow-sm hover:shadow-2xl hover:shadow-emerald-900/20 hover:-translate-y-2 transition-all duration-500">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-500 transition-all duration-500">
                <i class="bi bi-chat-dots text-emerald-600 text-2xl group-hover:text-white transition-colors"></i>
            </div>
            <h2 class="font-extrabold text-2xl mb-4 text-emerald-950 tracking-tight">Share Your Voice</h2>
            <p class="text-slate-500 leading-relaxed font-medium">
                Your feedback matters. Sharing your experience helps improve this sanctuary and reminds you that your feelings are heard.
            </p>
        </div>
    </div>
</div>

<div class="bottom-gradient py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-emerald-900 rounded-[48px] p-10 md:p-20 text-white overflow-hidden relative shadow-2xl shadow-emerald-900/20">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight">Why start <br> meditation today?</h2>
                    <p class="text-emerald-100/80 text-lg leading-relaxed mb-8 font-medium">
                        Meditation is more than just sitting quietly. It is a scientifically proven method to reorganize how your brain reacts to tension. By practicing just 10 minutes a day.
                    </p>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center border border-emerald-500/30">
                                <i class="bi bi-check-lg text-emerald-400"></i>
                            </div>
                            <span class="text-lg font-bold">Supports heart health and relaxation</span>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center border border-emerald-500/30">
                                <i class="bi bi-check-lg text-emerald-400"></i>
                            </div>
                            <span class="text-lg font-bold">Improves sleep and mental focus</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-10 rounded-[40px] border border-white/10">
                    <div class="mb-6">
                        <i class="bi bi-info-circle text-emerald-400 text-3xl"></i>
                    </div>
                    <h4 class="text-2xl font-black mb-4 tracking-tight">Meditation Insight</h4>
                    <p class="text-emerald-50 text-lg leading-relaxed font-medium">
                        Meditation includes breathing, mindfulness, mantra, spiritual,
                        movement, and sleep practices. Each technique gently calms the
                        mind, reduces stress, and supports emotional balance.
                    </p>
                </div>
            </div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-[100px]"></div>
        </div>
    </div>
</div>

<div class="py-24 bg-emerald-100/80 border-t border-emerald-200">
    <div class="max-w-4xl mx-auto text-center px-6 relative">
        <i class="fa-solid fa-quote-left text-emerald-400/40 text-6xl mb-8 block"></i>
        <p class="text-3xl md:text-4xl font-extrabold text-emerald-950 leading-tight">
            Healing begins with awareness. Take one gentle step toward emotional balance today.
        </p>
        <div class="mt-12 w-16 h-1.5 bg-emerald-500 mx-auto rounded-full shadow-sm"></div>
    </div>
</div>

@endsection
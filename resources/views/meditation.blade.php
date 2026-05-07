@extends('layouts.public')

@section('title', 'Meditation Tips')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-section {
        animation: fade-in 0.8s ease-out forwards;
    }
    .gradient-text {
        background: linear-gradient(90deg, #065f46, #10b981);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>

<div class="bg-emerald-50/50 py-20 px-6 border-b border-emerald-100">
    <div class="max-w-4xl mx-auto text-center animate-section">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white border border-emerald-200 text-emerald-600 text-[10px] font-bold tracking-[0.2em] mb-6 uppercase shadow-sm">
            Inner Peace
        </span>

        <!-- UPDATED HEADING -->
        <h1 class="text-4xl md:text-6xl font-black mb-8 text-emerald-950 leading-tight">
            <span class="gradient-text">Meditation Guide</span>
        </h1>

        <p class="text-lg md:text-xl text-slate-600 leading-relaxed font-medium">
            Meditation is a timeless practice that helps individuals connect with their inner self and develop a deeper awareness of their thoughts and emotions. 
            Rather than forcing the mind to be silent, meditation teaches people to observe thoughts calmly, allowing the mind to become naturally peaceful and balanced.
        </p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <div class="lg:col-span-2 space-y-12">
            
            {{-- History of Meditation --}}
            <section class="animate-section" style="animation-delay: 0.2s">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                        <i class="bi bi-journal-bookmark-fill text-xl"></i>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-emerald-950 tracking-tight">History of Meditation</h2>
                </div>
                
                <div class="text-slate-600 space-y-6 font-medium leading-relaxed">
                    <p>
                        Meditation has existed for thousands of years and its earliest origins can be traced to ancient India. 
                        Historical evidence suggests that meditation practices were mentioned in the Vedas, some of the oldest 
                        spiritual texts in the world, written more than 3000 years ago.
                    </p>

                    <div class="bg-slate-50 p-8 rounded-[32px] border-l-8 border-emerald-500 italic text-emerald-900 shadow-sm">
                        "Rather than escaping reality, meditation was a method to face reality with wisdom, awareness, and balance."
                    </div>

                    <p>
                        Over time, meditation became an important part of several spiritual traditions including Hinduism and Buddhism. 
                        Buddhist monks practiced meditation to develop mindfulness, compassion, and mental clarity.
                    </p>

                    <p>
                        As centuries passed, meditation slowly spread across different cultures and regions of the world. 
                        Although the techniques evolved, the central goal remained the same: calming the mind and developing 
                        a deeper connection with the present moment.
                    </p>
                </div>
            </section>

            {{-- Meditation in Modern World --}}
            <section class="bg-emerald-900 p-10 md:p-14 rounded-[48px] text-white shadow-2xl shadow-emerald-900/20 animate-section" style="animation-delay: 0.3s">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-white/10 text-emerald-400 rounded-xl flex items-center justify-center">
                        <i class="bi bi-globe-americas text-xl"></i>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black tracking-tight text-white">Meditation in the Modern World</h2>
                </div>

                <div class="space-y-4">
                    <p class="text-emerald-50/80 text-lg leading-relaxed font-medium">
                        In today's fast-paced world filled with academic pressure, work stress, and constant digital distractions, 
                        many people struggle to maintain emotional balance.
                    </p>

                    <p class="text-emerald-50/80 text-lg leading-relaxed font-medium">
                        Scientific research now shows that meditation can reduce stress, improve focus, and support better mental health.
                    </p>

                    <p class="text-emerald-50/80 text-lg leading-relaxed font-medium">
                        Today meditation is no longer limited to spiritual traditions. It has become a practical and accessible 
                        tool for everyday life.
                    </p>
                </div>
            </section>
        </div>

        {{-- Sidebar Techniques --}}
        <div class="space-y-8 animate-section" style="animation-delay: 0.4s">
            <h2 class="text-2xl font-black text-emerald-950 mb-6 flex items-center gap-3">
                <i class="bi bi-command text-emerald-500"></i> Techniques
            </h2>
            
            <div class="space-y-4">

                <div class="group p-6 bg-white border border-emerald-100 rounded-[32px] hover:bg-emerald-50 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-3">
                        <i class="bi bi-arrow-repeat text-emerald-600 text-xl"></i>
                        <h3 class="font-black text-emerald-900">Mantra</h3>
                    </div>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">
                        Repeating a calming word, phrase, or sound to focus the mind and create a deep sense of inner stillness.
                    </p>
                </div>

                <div class="group p-6 bg-white border border-emerald-100 rounded-[32px] hover:bg-emerald-50 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-3">
                        <i class="bi bi-person-walking text-emerald-600 text-xl"></i>
                        <h3 class="font-black text-emerald-900">Movement</h3>
                    </div>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">
                        Combining gentle body movements such as yoga or walking with mindful breathing and awareness.
                    </p>
                </div>

                <div class="group p-6 bg-white border border-emerald-100 rounded-[32px] hover:bg-emerald-50 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-3">
                        <i class="bi bi-infinity text-emerald-600 text-xl"></i>
                        <h3 class="font-black text-emerald-900">Spiritual</h3>
                    </div>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">
                        Reflective meditation that focuses on meaning, inner peace, and developing a deeper connection with the self.
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Footer Quote Section --}}
    <div class="mt-20 py-16 px-8 bg-emerald-100/80 border border-emerald-200 rounded-[48px] text-center text-emerald-950 relative overflow-hidden shadow-sm">
    
        <i class="bi bi-quote text-emerald-400 text-5xl mb-6 block"></i>

        <p class="text-2xl md:text-3xl font-extrabold leading-tight max-w-4xl mx-auto">
            "Meditation is not about avoiding life’s challenges, but about understanding them with a calm and balanced mind."
        </p>

        <div class="mt-10 flex justify-center">
            <div class="w-14 h-1 bg-emerald-500 rounded-full"></div>
        </div>

        <div class="absolute -top-20 -left-20 w-64 h-64 bg-emerald-300/30 rounded-full blur-[80px]"></div>
        <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-emerald-300/30 rounded-full blur-[80px]"></div>

    </div>
</div>

@endsection
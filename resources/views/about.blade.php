@extends('layouts.public')

@section('title', 'About Us')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    @keyframes fade-up {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
        animation: fade-up 0.8s ease-out forwards;
    }
    .about-gradient {
        background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
    }
    .title-icon-glow {
        filter: drop-shadow(0 0 8px rgba(16, 185, 129, 0.4));
    }
</style>

<div class="about-gradient pt-24 pb-16 px-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-200/30 blur-[100px] rounded-full -z-10"></div>
    
    <div class="max-w-4xl mx-auto text-center animate-fade-up">
        <span class="inline-block px-5 py-2 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold tracking-[0.3em] mb-6 uppercase">
            Our Mission
        </span>
        
        <h1 class="text-4xl md:text-6xl font-black mb-8 text-emerald-950 tracking-tight leading-tight">
            About This <span class="text-emerald-500">Project</span>
        </h1>
        
        <p class="text-lg md:text-xl text-slate-600 leading-relaxed font-medium">
            Emotional Well-Being is a digital platform created to encourage
            mindful living, emotional awareness, and mental balance. The goal
            of this project is to make meditation and self-reflection simple,
            approachable, and useful for everyday life.
        </p>
    </div>
</div>

<div class="py-20 bg-white px-6">
    <div class="max-w-5xl mx-auto">
        
        <div class="mb-20 rounded-[40px] overflow-hidden shadow-2xl animate-fade-up" style="animation-delay: 0.1s">
            <img src="{{ asset('meditation_images/meditation_lake.png') }}" 
                class="w-full h-64 md:h-96 object-cover">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 animate-fade-up" style="animation-delay: 0.2s">
                <p class="text-slate-600 text-lg leading-relaxed font-medium border-l-4 border-emerald-500 pl-6">
                    The purpose of this platform is to provide a peaceful space
                    where individuals can explore meditation techniques,
                    understand their emotions, and develop healthier mental habits.
                </p>
                <p class="text-slate-600 text-lg leading-relaxed font-medium pl-7">
                    Through simple guidance and accessible content, the project
                    introduces beginners to mindfulness practices such as breathing
                    awareness, relaxation meditation, and emotional reflection.
                </p>
            </div>

            <div class="bg-emerald-50 p-10 rounded-[40px] border border-emerald-100 shadow-sm animate-fade-up" style="animation-delay: 0.4s">
                <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                    <i class="bi bi-shield-check text-2xl"></i>
                </div>
                <p class="text-emerald-900 text-lg leading-relaxed font-bold">
                    Emotional wellness allows people to manage stress,
                    recognize their feelings, and maintain inner balance.
                    Meditation practices help calm the mind, improve focus,
                    and build a stronger connection between thoughts,
                    emotions, and daily behavior.
                </p>
            </div>
        </div>

        <div class="mt-20 p-12 bg-emerald-950 rounded-[48px] text-center text-white relative overflow-hidden shadow-2xl animate-fade-up" style="animation-delay: 0.6s">
            <div class="relative z-10">
                <i class="bi bi-suit-heart-fill text-emerald-400 text-3xl mb-6 block"></i>
                <p class="text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto">
                    By combining mood tracking with meditation guidance,
                    this project encourages users to pause, reflect on their
                    emotions, and gradually develop healthier habits that
                    support long-term emotional well-being.
                </p>
            </div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-[80px]"></div>
        </div>
    </div>
</div>

@endsection
@extends('layouts.app')

@section('title', 'Settings - TaskKo')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Settings <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Tweak things your way.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-12 text-center hover:shadow-lg transition-shadow duration-300">
        <div class="mb-4 float-animation">
            <svg class="w-24 h-24 text-warm-border mx-auto" viewBox="0 0 100 100" fill="none">
                <circle cx="50" cy="50" r="12" stroke="currentColor" stroke-width="3" fill="none"/>
                <path d="M50 25V35M50 65V75M25 50H35M65 50H75" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                <path d="M33 33L40 40M60 60L67 67M33 67L40 60M60 40L67 33" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity="0.6"/>
                <circle cx="50" cy="50" r="4" fill="currentColor" opacity="0.5"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-charcoal mb-2">Settings Coming Soon!</h3>
        <p class="text-warm-gray font-semibold">Customize your experience to match your vibe.</p>
    </div>
</div>
@endsection

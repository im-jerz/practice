@extends('layouts.app')

@section('title', 'Calendar - TaskKo')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Calendar <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Stay on track with your schedule.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-12 text-center hover:shadow-lg transition-shadow duration-300">
        <div class="mb-4 float-animation">
            <svg class="w-24 h-24 text-warm-border mx-auto" viewBox="0 0 100 100" fill="none">
                <rect x="15" y="20" width="70" height="65" rx="10" stroke="currentColor" stroke-width="3" fill="none"/>
                <path d="M15 40H85" stroke="currentColor" stroke-width="3"/>
                <circle cx="35" cy="30" r="3" fill="currentColor"/>
                <circle cx="50" cy="30" r="3" fill="currentColor"/>
                <circle cx="65" cy="30" r="3" fill="currentColor"/>
                <rect x="25" y="50" width="12" height="12" rx="3" fill="currentColor" opacity="0.6"/>
                <rect x="44" y="50" width="12" height="12" rx="3" fill="currentColor" opacity="0.4"/>
                <rect x="63" y="50" width="12" height="12" rx="3" fill="currentColor" opacity="0.6"/>
                <rect x="25" y="66" width="12" height="12" rx="3" fill="currentColor" opacity="0.3"/>
                <rect x="44" y="66" width="12" height="12" rx="3" fill="currentColor" opacity="0.6"/>
                <rect x="63" y="66" width="12" height="12" rx="3" fill="currentColor" opacity="0.4"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-charcoal mb-2">Calendar Coming Soon!</h3>
        <p class="text-warm-gray font-semibold">Your calendar view is being crafted with care.</p>
    </div>
</div>
@endsection

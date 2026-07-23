@extends('layouts.app')

@section('title', 'Collab - TaskKo')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Collab <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Teamwork makes the dream work.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-12 text-center hover:shadow-lg transition-shadow duration-300">
        <div class="mb-4 float-animation">
            <svg class="w-24 h-24 text-warm-border mx-auto" viewBox="0 0 100 100" fill="none">
                <circle cx="35" cy="35" r="12" stroke="currentColor" stroke-width="3" fill="none"/>
                <circle cx="65" cy="35" r="12" stroke="currentColor" stroke-width="3" fill="none"/>
                <circle cx="50" cy="65" r="12" stroke="currentColor" stroke-width="3" fill="none"/>
                <path d="M35 47C35 55 41 60 50 60" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M65 47C65 55 59 60 50 60" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M23 35H15M85 35H77M50 18V10M50 90V82" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity="0.5"/>
                <circle cx="15" cy="35" r="2" fill="currentColor" opacity="0.4"/>
                <circle cx="85" cy="35" r="2" fill="currentColor" opacity="0.4"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-charcoal mb-2">Collaboration Coming Soon!</h3>
        <p class="text-warm-gray font-semibold">Connect with your team and conquer projects together.</p>
    </div>
</div>
@endsection

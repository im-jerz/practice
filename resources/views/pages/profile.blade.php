@extends('layouts.app')

@section('title', 'Profile - TaskKo')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Profile <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Your space, your story.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-12 text-center hover:shadow-lg transition-shadow duration-300">
        <div class="mb-6">
            <div class="w-24 h-24 rounded-full bg-terracotta flex items-center justify-center text-white text-4xl font-black mx-auto shadow-sm">
                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
            </div>
        </div>
        <h3 class="text-2xl font-black text-charcoal mb-1">{{ Auth::user()->username }}</h3>
        <p class="text-warm-gray font-semibold mb-6">{{ Auth::user()->email }}</p>
        <div class="inline-flex items-center gap-2 px-6 py-3 bg-[#FDF2EC] rounded-xl text-terracotta text-sm font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Profile page coming soon
        </div>
    </div>
</div>
@endsection

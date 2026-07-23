@extends('layouts.app')

@section('title', 'Dashboard - TaskKo')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Dashboard <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Here's your cozy corner — let's see how things are looking!</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-[#FFF0EB] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-warm-gray font-bold uppercase tracking-wide">Due This Week</p>
                    <p class="text-2xl font-black text-charcoal">{{ $stats['due_this_week'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-[#FEF6E9] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-[#B8860B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-warm-gray font-bold uppercase tracking-wide">Overdue</p>
                    <p class="text-2xl font-black {{ $stats['overdue'] > 0 ? 'text-red-500' : 'text-charcoal' }}">{{ $stats['overdue'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-[#EDF7ED] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-sage-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-warm-gray font-bold uppercase tracking-wide">Done This Week</p>
                    <p class="text-2xl font-black text-sage-dark">{{ $stats['done_this_week'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-[#FDF2EC] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-warm-gray font-bold uppercase tracking-wide">Total Done</p>
                    <p class="text-2xl font-black text-charcoal">{{ $stats['total_completed'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">
        <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-warm-border p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-black text-charcoal flex items-center gap-2">
                    <svg class="w-5 h-5 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                    </svg>
                    Priority Breakdown
                </h3>
                <span class="text-xs text-warm-gray font-bold bg-light-gray px-3 py-1 rounded-full">Active tasks</span>
            </div>
            <div class="space-y-4">
                @php
                    $priorityLabels = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
                    $priorityColors = [
                        'high' => ['bar' => '#e8836a', 'bg' => 'bg-[#FFF0EB]', 'text' => 'text-coral'],
                        'medium' => ['bar' => '#f5c08a', 'bg' => 'bg-[#FEF6E9]', 'text' => 'text-[#B8860B]'],
                        'low' => ['bar' => '#8fb996', 'bg' => 'bg-[#EDF7ED]', 'text' => 'text-sage-dark'],
                    ];
                @endphp
                @foreach(['high', 'medium', 'low'] as $key)
                    @php
                        $count = $priorityCounts[$key];
                        $pct = $priorityMax > 0 ? round($count / $priorityMax * 100) : 0;
                        $color = $priorityColors[$key];
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-sm font-bold text-charcoal">{{ $priorityLabels[$key] }}</span>
                            <span class="text-sm font-black {{ $color['text'] }}">{{ $count }}</span>
                        </div>
                        <div class="w-full h-3 bg-light-gray rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%; background: {{ $color['bar'] }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($totalTasks > 0)
            <div class="mt-6 pt-5 border-t border-warm-border">
                <h4 class="text-sm font-bold text-charcoal mb-3">Status Overview</h4>
                <div class="flex gap-2">
                    @php
                        $statusData = [
                            'pending' => ['label' => 'Pending', 'color' => '#D97757', 'bg' => 'bg-[#FDF2EC]'],
                            'in_progress' => ['label' => 'In Progress', 'color' => '#e8836a', 'bg' => 'bg-[#FFF0EB]'],
                            'completed' => ['label' => 'Completed', 'color' => '#8fb996', 'bg' => 'bg-[#EDF7ED]'],
                        ];
                    @endphp
                    @foreach(['pending', 'in_progress', 'completed'] as $key)
                        @php
                            $count = $statusCounts[$key];
                            $pct = $totalTasks > 0 ? round($count / $totalTasks * 100) : 0;
                            $sd = $statusData[$key];
                        @endphp
                        <div class="flex-1 {{ $sd['bg'] }} rounded-xl p-3 text-center hover:-translate-y-0.5 transition-transform duration-200">
                            <div class="text-lg font-black" style="color: {{ $sd['color'] }};">{{ $count }}</div>
                            <div class="text-xs font-bold text-warm-gray mt-0.5">{{ $sd['label'] }}</div>
                            <div class="w-full h-1.5 bg-white/60 rounded-full mt-2 overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ $pct }}%; background: {{ $sd['color'] }};"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-warm-border p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-black text-charcoal flex items-center gap-2">
                    <svg class="w-5 h-5 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $monthName }}
                </h3>
                <span class="text-xs text-warm-gray font-bold bg-light-gray px-3 py-1 rounded-full">{{ $currentYear }}</span>
            </div>

            @php
                $dayLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                $today = (int)now()->format('j');
            @endphp

            <div class="grid grid-cols-7 gap-1 mb-2">
                @foreach($dayLabels as $label)
                    <div class="text-center text-xs font-bold text-warm-gray py-1">{{ $label }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-1">
                @for($i = 0; $i < $firstDayOfWeek; $i++)
                    <div class="aspect-square"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $hasTask = isset($monthTasks[$day]);
                        $isToday = $day === $today;
                        $dayClass = 'aspect-square rounded-xl flex items-center justify-center text-sm font-bold transition-all duration-200';
                        if ($isToday) {
                            $dayClass .= ' bg-terracotta text-white shadow-sm';
                        } elseif ($hasTask) {
                            $dayClass .= ' bg-[#FDF2EC] text-charcoal hover:bg-[#FBE5D8]';
                        } else {
                            $dayClass .= ' text-warm-gray hover:bg-light-gray';
                        }
                    @endphp
                    <div class="{{ $dayClass }} relative">
                        {{ $day }}
                        @if($hasTask && !$isToday)
                            <span class="absolute bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-terracotta"></span>
                        @endif
                    </div>
                @endfor
            </div>

            @if(count($monthTasks) > 0)
            <div class="mt-4 pt-4 border-t border-warm-border">
                <div class="flex items-center gap-2 text-xs text-warm-gray font-semibold">
                    <span class="w-2 h-2 rounded-full bg-terracotta"></span>
                    {{ count($monthTasks) }} day(s) with upcoming tasks this month
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-6 hover:shadow-lg transition-shadow duration-300">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="float-animation">
                    <svg class="w-10 h-10 text-terracotta" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-charcoal">Ready for more?</h3>
                    <p class="text-sm text-warm-gray font-semibold">You've got this — one task at a time!</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Task
                </a>
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 bg-[#FDF2EC] hover:bg-[#FBE5D8] text-terracotta px-5 py-2.5 rounded-xl text-sm font-bold transition-all hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    All Tasks
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

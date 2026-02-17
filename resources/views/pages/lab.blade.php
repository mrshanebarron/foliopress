@extends('layouts.app')
@section('title', 'Lab')
@section('content')

<section class="pt-10 pb-6 px-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-stone-900 mb-2">Lab</h1>
        <p class="text-stone-500 text-sm max-w-lg">Events, workshops, exhibitions, and community projects. Where books meet people.</p>
    </div>
</section>

{{-- Current --}}
@if($current->count())
<section class="px-6 pb-12">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-xs font-semibold text-terra-500 uppercase tracking-widest mb-6">Now Showing</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($current as $event)
                <a href="{{ route('event', $event->slug) }}" class="group bg-stone-900 rounded-xl overflow-hidden reveal">
                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full h-48 md:h-full object-cover">
                        <div class="p-6 flex flex-col justify-center">
                            <span class="text-terra-400 text-[11px] uppercase tracking-wider font-semibold mb-2">{{ str_replace('_', ' ', $event->type) }}</span>
                            <h3 class="font-serif text-lg text-white mb-2 group-hover:text-terra-300 transition-colors">{{ $event->title }}</h3>
                            <p class="text-stone-400 text-xs">
                                Until {{ \Carbon\Carbon::parse($event->ends_at)->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Upcoming --}}
@if($upcoming->count())
<section class="px-6 pb-16">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-xs font-semibold text-stone-500 uppercase tracking-widest mb-6">Upcoming</h2>
        <div class="space-y-4">
            @foreach($upcoming as $event)
                <a href="{{ route('event', $event->slug) }}" class="group flex flex-col md:flex-row gap-6 bg-white border border-stone-200 rounded-xl p-5 hover:shadow-sm transition-shadow reveal">
                    <div class="shrink-0 w-full md:w-48">
                        <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full h-36 md:h-full object-cover rounded-lg">
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-3 text-xs text-stone-400 mb-2">
                            <span class="text-terra-500 font-semibold">{{ \Carbon\Carbon::parse($event->starts_at)->format('M d, Y') }}</span>
                            <span class="capitalize">{{ str_replace('_', ' ', $event->type) }}</span>
                            @if($event->free)
                                <span class="px-2 py-0.5 bg-stone-100 rounded text-stone-500 font-medium">Free</span>
                            @elseif($event->price)
                                <span>€{{ number_format($event->price, 0) }}</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-xl font-semibold text-stone-900 group-hover:text-terra-600 transition-colors mb-2">{{ $event->title }}</h3>
                        <p class="text-stone-500 text-sm leading-relaxed">{{ Str::limit($event->description, 180) }}</p>
                        @if($event->capacity)
                            <div class="mt-3 flex items-center gap-2">
                                <div class="w-24 h-1.5 bg-stone-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-terra-500 rounded-full" style="width: {{ min(100, round(($event->registered / $event->capacity) * 100)) }}%"></div>
                                </div>
                                <span class="text-xs text-stone-400">{{ $event->registered }}/{{ $event->capacity }} registered</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Archive --}}
@if($past->count())
<section class="px-6 pb-20">
    <div class="max-w-7xl mx-auto border-t border-stone-200 pt-12">
        <h2 class="text-xs font-semibold text-stone-400 uppercase tracking-widest mb-8">Archive</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($past as $event)
                <div class="reveal opacity-75">
                    <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full h-44 object-cover rounded-lg mb-3 grayscale hover:grayscale-0 transition-all duration-500">
                    <p class="text-stone-400 text-xs">{{ \Carbon\Carbon::parse($event->starts_at)->format('M Y') }} &middot; {{ str_replace('_', ' ', $event->type) }}</p>
                    <h3 class="font-serif text-sm font-semibold text-stone-700 mt-1">{{ $event->title }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
